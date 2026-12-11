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
 * Add an "Import rubric from Excel" action box to the core advanced-grading
 * management page, after the Edit / Delete (or Define / Template) boxes.
 *
 * @module     mod_videoassessment/import_rubric_manage_button
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {

    var BTN_ID = 'vassmt-import-rubric-manage-btn';

    /**
     * Build the action box and append it to the actions row.
     *
     * @param {string} importUrl Destination URL (the rubric import page).
     * @param {string} label     Localised box label.
     */
    function inject(importUrl, label) {
        if (document.getElementById(BTN_ID)) {
            return;
        }
        var container = document.querySelector('#region-main .actions')
            || document.querySelector('.actions');
        if (!container) {
            return;
        }

        var anchor = document.createElement('a');
        anchor.id = BTN_ID;
        // Same classes as the core action boxes so the card styling,
        // border and sizing match exactly.
        anchor.className = 'action btn btn-lg';
        anchor.href = importUrl;

        // The markup core renders for the i/import pix icon.
        var icon = document.createElement('i');
        icon.className = 'icon fa fa-upload fa-fw';
        icon.setAttribute('aria-hidden', 'true');
        anchor.appendChild(icon);

        var text = document.createElement('div');
        text.className = 'action-text';
        text.textContent = label;
        anchor.appendChild(text);

        container.appendChild(anchor);
    }

    return {
        init: function(importUrl, label) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    inject(importUrl, label);
                });
            } else {
                inject(importUrl, label);
            }
        },
        // Exposed for testing only.
        _inject: inject,
    };
});
