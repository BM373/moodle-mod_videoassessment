// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Video upload on phones and tablets, in pieces.
 *
 * The whole file used to go in one request. On a phone that request breaks
 * when the screen locks, the learner switches apps or the network changes,
 * and the learner saw an empty error box or a spinner that never stopped.
 * Now the file goes to upload_chunk.php a few megabytes at a time. A piece
 * that fails is sent again after a short wait, or as soon as the page is
 * visible again, and the upload goes on from what the server already has,
 * even after the page is reloaded and the same file is chosen again. The
 * page shows how much has arrived and asks the phone to keep the screen on.
 * When every piece is in, the form is submitted without the file.
 *
 * @module     mod_videoassessment/mobile_upload
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['core/str', 'core/notification', 'core_form/changechecker'], function(Str, Notification, ChangeChecker) {
    'use strict';

    /** Seconds to wait before sending a failed request again; the last one repeats. */
    var RETRY_DELAYS = [2, 4, 8, 15, 30];
    /** Failures in a row before the upload stops and waits for the learner (about ten minutes). */
    var MAX_FAILURES = 25;
    /** A request that sends nothing for this long is given up and sent again. */
    var STALL_MS = 60000;
    /** Smallest piece, when a web server refuses larger requests. */
    var MIN_PIECE = 262144;
    /** Files over this size need a confirmation, as before. */
    var LARGE_FILE = 500000000;

    var config = null;
    var text = {};
    var els = {};
    var busy = false;
    var wakeLock = null;
    var wakeWait = null;

    /**
     * Put values into a string fetched with placeholders.
     *
     * @param {string} template String with {name} placeholders.
     * @param {Object} values Values by name.
     * @returns {string}
     */
    var fill = function(template, values) {
        return Object.keys(values).reduce(function(out, name) {
            return out.split('{' + name + '}').join(values[name]);
        }, template);
    };

    /**
     * Megabytes with one decimal.
     *
     * @param {number} bytes
     * @returns {string}
     */
    var mb = function(bytes) {
        return (bytes / 1048576).toFixed(1) + ' MB';
    };

    /**
     * Show the progress of the upload.
     *
     * @param {number} done Bytes on the server.
     * @param {number} total Bytes in the file.
     */
    var showProgress = function(done, total) {
        var percent = total > 0 ? Math.min(100, Math.floor(done * 100 / total)) : 0;
        els.progress.hidden = false;
        els.bar.style.width = percent + '%';
        els.bar.setAttribute('aria-valuenow', String(percent));
        els.status.textContent = fill(text.progress, {percent: percent, done: mb(done), total: mb(total)});
    };

    /**
     * Show a message under the progress bar, such as a retry countdown.
     *
     * @param {string} message
     */
    var showStatus = function(message) {
        els.progress.hidden = false;
        els.status.textContent = message;
    };

    /**
     * Show an error and let the learner press Upload again.
     *
     * @param {string} message
     */
    var showError = function(message) {
        els.error.textContent = message;
        els.error.hidden = false;
    };

    /**
     * Hide the error box.
     */
    var hideError = function() {
        els.error.hidden = true;
        els.error.textContent = '';
    };

    /**
     * Ask the phone not to lock the screen while the upload runs.
     * Safari supports this from iOS 16.4; elsewhere nothing happens.
     */
    var keepScreenOn = function() {
        if (!busy || wakeLock || !navigator.wakeLock || document.visibilityState !== 'visible') {
            return;
        }
        navigator.wakeLock.request('screen').then(function(lock) {
            wakeLock = lock;
            lock.addEventListener('release', function() {
                wakeLock = null;
            });
            return lock;
        }).catch(function() {
            wakeLock = null;
        });
    };

    /**
     * Let the screen lock again.
     */
    var releaseScreen = function() {
        if (wakeLock) {
            wakeLock.release().catch(function() {
                // Already released by the browser.
            });
            wakeLock = null;
        }
    };

    /**
     * Wait before a retry, showing a countdown. Ends early when the page is
     * shown again, because that is usually when the connection is back.
     *
     * @param {number} seconds
     * @returns {Promise}
     */
    var waitToRetry = function(seconds) {
        return new Promise(function(resolve) {
            var left = seconds;
            var timer = null;
            var done = function() {
                clearInterval(timer);
                wakeWait = null;
                resolve();
            };
            var tick = function() {
                if (left <= 0) {
                    done();
                    return;
                }
                showStatus(fill(text.retrying, {seconds: left}));
                left--;
            };
            wakeWait = done;
            timer = setInterval(tick, 1000);
            tick();
        });
    };

    /**
     * POST form data and wait for the answer. Never rejects: a lost
     * connection, a stalled send or a stopped request give status 0.
     *
     * @param {string} url
     * @param {FormData} data
     * @param {Function|null} onProgress Called with the bytes of this request sent so far.
     * @returns {Promise<{status: number, text: string, url: string}>}
     */
    var post = function(url, data, onProgress) {
        return new Promise(function(resolve) {
            var xhr = new XMLHttpRequest();
            var last = Date.now();
            var watchdog = setInterval(function() {
                // Timers sleep while the screen is locked, so after it is
                // unlocked this also catches a request the phone dropped.
                if (Date.now() - last > STALL_MS) {
                    xhr.abort();
                }
            }, 5000);
            var finish = function(status) {
                clearInterval(watchdog);
                resolve({status: status, text: xhr.responseText || '', url: xhr.responseURL || ''});
            };
            xhr.upload.onprogress = function(e) {
                last = Date.now();
                if (onProgress) {
                    onProgress(e.loaded);
                }
            };
            xhr.onload = function() {
                finish(xhr.status);
            };
            xhr.onerror = xhr.onabort = xhr.ontimeout = function() {
                finish(0);
            };
            xhr.open('POST', url);
            xhr.send(data);
        });
    };

    /**
     * Read a JSON answer.
     *
     * @param {string} body
     * @returns {Object|null}
     */
    var parseJson = function(body) {
        try {
            var value = JSON.parse(body);
            return value && typeof value === 'object' ? value : null;
        } catch (e) {
            return null;
        }
    };

    /**
     * The message of a Moodle error page, if the answer is one.
     *
     * @param {string} body HTML.
     * @returns {string}
     */
    var pageError = function(body) {
        var doc = new DOMParser().parseFromString(body, 'text/html');
        // Moodle's error page, an error notice, or a field error of the form.
        var texts = Array.from(doc.querySelectorAll('.errormessage, .alert-danger, .invalid-feedback'), function(node) {
            return node.textContent.replace(/\s+/g, ' ').trim();
        });
        return texts.find(function(text) {
            return text !== '';
        }) || '';
    };

    /**
     * Send one request to upload_chunk.php until it gets an answer the
     * upload can use, retrying while the connection is lost.
     *
     * @param {Object} upload State of the upload.
     * @param {boolean} withPiece Send the next piece; otherwise only ask how much has arrived.
     * @returns {Promise<number>} Bytes the server has.
     */
    var sendPiece = async function(upload, withPiece) {
        var onProgress = function(sent) {
            showProgress(Math.min(upload.file.size, upload.offset + sent), upload.file.size);
        };
        for (;;) {
            var data = new FormData();
            data.append('id', config.cmid);
            data.append('sesskey', M.cfg.sesskey);
            data.append('uploadid', upload.id);
            data.append('total', upload.file.size);
            if (withPiece) {
                data.append('offset', upload.offset);
                data.append('chunk', upload.file.slice(upload.offset, upload.offset + upload.chunk), 'chunk');
            }
            var result = await post(config.chunkurl, data, withPiece ? onProgress : null);
            var json = parseJson(result.text);
            if (json && typeof json.received === 'number') {
                upload.failures = 0;
                return json.received;
            }
            if (json && json.error) {
                // Refused by Moodle: too large, logged out, no permission.
                throw new Error(json.error);
            }
            if (withPiece && result.status === 413 && upload.chunk > MIN_PIECE) {
                // A web server in front of Moodle takes smaller requests.
                upload.chunk = Math.floor(upload.chunk / 2);
            } else {
                await retry(upload);
            }
        }
    };

    /**
     * Count a failure and wait, or stop the upload after too many in a row.
     *
     * @param {Object} upload State of the upload.
     * @returns {Promise}
     */
    var retry = async function(upload) {
        upload.failures++;
        if (upload.failures > MAX_FAILURES) {
            throw new Error(text.stopped);
        }
        await waitToRetry(RETRY_DELAYS[Math.min(upload.failures, RETRY_DELAYS.length) - 1]);
    };

    /**
     * Submit the form without the file, once every piece has arrived.
     *
     * @param {HTMLFormElement} form
     * @param {Object} upload State of the upload.
     * @returns {Promise<Object>} The server's answer, {action: ...}.
     */
    var submitForm = async function(form, upload) {
        for (;;) {
            showStatus(text.saving);
            var data = new FormData(form);
            data.delete('mobilevideo');
            data.set('chunkupload', upload.id);
            data.set('chunkname', upload.file.name);
            data.set('chunktotal', upload.file.size);
            var result = await post(form.getAttribute('action'), data, null);
            var json = parseJson(result.text);
            if (json && typeof json.action !== 'undefined') {
                return json;
            }
            if (result.status !== 0 && result.status < 500) {
                throw new Error(fill(text.notsaved, {message: pageError(result.text) || ('HTTP ' + result.status)}));
            }
            // The server remembers a saved upload, so sending again is safe.
            await retry(upload);
        }
    };

    /**
     * Random id for a new upload.
     *
     * @returns {string} 32 hexadecimal digits.
     */
    var newUploadId = function() {
        var bytes = new Uint8Array(16);
        window.crypto.getRandomValues(bytes);
        return Array.prototype.map.call(bytes, function(b) {
            return ('0' + b.toString(16)).slice(-2);
        }).join('');
    };

    /**
     * Read or write the browser's storage, which can be switched off.
     *
     * @param {string} key
     * @param {string|null|undefined} value String to write, null to delete, undefined to read.
     * @returns {string|null}
     */
    var stored = function(key, value) {
        try {
            if (value === undefined) {
                return window.localStorage.getItem(key);
            }
            if (value === null) {
                window.localStorage.removeItem(key);
            } else {
                window.localStorage.setItem(key, value);
            }
        } catch (e) {
            // Private browsing: the upload still works, it just cannot resume after a reload.
        }
        return null;
    };

    /**
     * Upload the file, then submit the form.
     *
     * @param {HTMLFormElement} form
     * @param {File} file
     * @returns {Promise}
     */
    var start = async function(form, file) {
        var key = 'mod_videoassessment_upload_' + config.cmid + '_'
            + [file.name, file.size, file.lastModified].join('_');
        var upload = {
            file: file,
            id: stored(key) || newUploadId(),
            offset: 0,
            failures: 0,
            chunk: config.chunksize,
        };
        stored(key, upload.id);

        busy = true;
        els.button.disabled = true;
        hideError();
        keepScreenOn();
        showProgress(0, file.size);
        try {
            upload.offset = await sendPiece(upload, false);
            while (upload.offset < file.size) {
                showProgress(upload.offset, file.size);
                upload.offset = await sendPiece(upload, true);
            }
            showProgress(file.size, file.size);
            var answer = await submitForm(form, upload);
            stored(key, null);
            ChangeChecker.markFormSubmitted(form);
            window.onbeforeunload = null;
            var target = new URL(form.getAttribute('action'), window.location.href);
            target.search = '';
            target.searchParams.set('id', config.cmid);
            if (answer.action) {
                target.searchParams.set('action', answer.action);
            }
            window.location.href = target.toString();
        } catch (error) {
            busy = false;
            els.button.disabled = false;
            releaseScreen();
            els.progress.hidden = true;
            showError(error && error.message ? error.message : text.stopped);
        }
    };

    /**
     * Handle the form's submission.
     *
     * @param {HTMLFormElement} form
     * @param {Promise} ready Resolves when the strings are loaded.
     * @param {Event} e
     * @returns {Promise}
     */
    var onSubmit = async function(form, ready, e) {
        var type = form.querySelector('input[name="upload"]:checked');
        if (!type || type.value !== '0') {
            // A video link: the form is submitted as it is.
            return;
        }
        e.preventDefault();
        if (busy) {
            return;
        }
        await ready;
        var file = els.input.files && els.input.files[0];
        if (!file) {
            showError(text.nofile);
        } else if (config.maxbytes > 0 && file.size > config.maxbytes) {
            showError(text.toolarge);
        } else if (file.size > LARGE_FILE) {
            Notification.confirm(text.large, '', text.upload, text.cancel, function() {
                start(form, file);
            });
        } else {
            await start(form, file);
        }
    };

    return {
        /**
         * Set up the upload form for phones.
         *
         * @param {Object} options
         * @param {number} options.cmid Course module id.
         * @param {string} options.chunkurl URL of upload_chunk.php.
         * @param {number} options.chunksize Bytes per piece.
         * @param {number} options.maxbytes Largest file, 0 for no limit.
         * @param {string} options.maxsize The same, for people.
         */
        init: function(options) {
            config = options;
            var form = document.getElementById('mobileform');
            els = {
                button: form && form.querySelector('#id_submitbutton'),
                input: form && form.querySelector('#id_mobilevideo'),
                progress: form && form.querySelector('.va-mobile-upload-progress'),
                bar: form && form.querySelector('.va-mobile-upload-progress .progress-bar'),
                status: form && form.querySelector('.va-mobile-upload-status'),
                error: form && form.querySelector('.va-mobile-upload-error'),
            };
            if (!els.button || !els.input || !els.progress || !els.error) {
                return;
            }
            var ready = Str.get_strings([
                {key: 'mobileuploadprogress', component: 'mod_videoassessment',
                    param: {percent: '{percent}', done: '{done}', total: '{total}'}},
                {key: 'mobileuploadretrying', component: 'mod_videoassessment', param: '{seconds}'},
                {key: 'mobileuploadsaving', component: 'mod_videoassessment'},
                {key: 'mobileuploadstopped', component: 'mod_videoassessment'},
                {key: 'mobileuploadnotsaved', component: 'mod_videoassessment', param: '{message}'},
                {key: 'uploadtoolarge', component: 'mod_videoassessment', param: options.maxsize},
                {key: 'erroruploadvideo', component: 'mod_videoassessment'},
                {key: 'uploadmessage', component: 'mod_videoassessment'},
                {key: 'upload', component: 'moodle'},
                {key: 'cancel', component: 'moodle'},
            ]).then(function(s) {
                text = {
                    progress: s[0], retrying: s[1], saving: s[2], stopped: s[3], notsaved: s[4],
                    toolarge: s[5], nofile: s[6], large: s[7], upload: s[8], cancel: s[9],
                };
                return text;
            });
            // Listen at once: a submission before the strings arrive must not
            // fall through to the browser, which would send the whole file.
            form.addEventListener('submit', function(e) {
                onSubmit(form, ready, e).catch(Notification.exception);
            });
            document.addEventListener('visibilitychange', function() {
                if (busy && document.visibilityState === 'visible') {
                    keepScreenOn();
                    if (wakeWait) {
                        wakeWait();
                    }
                }
            });
        },
    };
});
