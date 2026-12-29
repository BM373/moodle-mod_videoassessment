# Changelog

All notable changes to **mod_videoassessment** will be documented in this file.

This project adheres to [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and (from this fork onwards) uses [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Uploads from phones and the AI policy (release 1.3.0-beta8, build `2026121101`)

#### Fixed
- **Videos of 20 to 60 MB could not be uploaded from an iPhone.** On phones and
  tablets the whole file went to the server in one request. When the screen locked,
  the learner switched apps or the network changed, that request broke and the upload
  started again from nothing; the page showed an empty box titled "undefined", or a
  spinner that never stopped. The file now goes to `upload_chunk.php` in pieces of up
  to 4 MB (smaller when PHP's upload limits are lower, and halved again if a web
  server in front of Moodle refuses a request as too large). A piece that fails is sent
  again after a short wait, or as soon as the page is shown again, and the upload goes
  on from what the server already has. This works even after the page is reloaded and
  the same file is chosen again. The page shows a progress bar with the
  megabytes sent, asks the learner to keep it open, and asks the phone to keep the
  screen on while it runs (iOS 16.4 and later). After many failures in a row it stops
  and says that pressing *Upload* goes on from where it stopped. When every piece is
  in, the form is submitted without the file; the server joins the pieces and saves
  the video as before. A repeated submission returns the first answer instead of
  saving a second video, and waits for it if the first is still being saved. The size limit is the one the upload form already had (site,
  course and PHP). Pieces of an upload abandoned for a day are removed when the next
  upload in the activity starts. Uploads from computers and recordings are unchanged.
- **Learners were not told that AI feedback waits for the AI policy.** A submitted
  video goes to the AI only after its learner accepts the site's AI usage policy, which
  is shown on the AI feedback page. A learner who only uploads may never open that page,
  so the upload got no feedback and nothing said why. The activity page and the upload
  page now tell such a learner, with a button to the page where the policy can be read
  and accepted. It is shown only when the activity sends submitted videos to the AI and
  the site's AI is set up.

#### Security
- **Learners could download everyone's results.** The *Download results in Excel* link
  is shown to teachers only, but its address worked for anyone who could open the
  activity. It now requires the capability to grade (`mod/videoassessment:grade`).
  PR #68 makes the same check in its rewritten report; keep that one when the two meet.

### GitHub releases from `version.php`

#### Added
- **A push to `main` whose CI passes publishes a GitHub release.** The job
  *Release from version.php* in `moodle-ci.yml` runs after every other job has
  passed. It takes `$plugin->release` from `version.php`, tags the commit with
  the version at its start (`1.3.0-beta6 (Build: 2026111000)` becomes the tag
  `v1.3.0-beta6`) and uses the whole string as the release title. A version with
  a suffix such as `-beta6` is marked as a pre-release. The notes link to this
  changelog and list the merged pull requests. When that release already exists,
  nothing is published, so a new release needs a new `$plugin->release`.
- **The release carries a plugin ZIP that CI has installed.** The job *Package
  the plugin ZIP* builds `mod_videoassessment-<version>.zip` with one folder,
  `videoassessment`, as Moodle expects. Files marked `export-ignore` in
  `.gitattributes` (`.github`, `.gitattributes`, `.gitignore`) are left out of it
  and of GitHub's source archives. The jobs *Install the ZIP on
  MOODLE_405_STABLE* and *MOODLE_503_STABLE* install it on a fresh site the way
  *Site administration > Plugins > Install plugins > Install plugin from ZIP
  file* does (`.github/scripts/zip_install_check.php`), run the upgrade, create an
  activity and check the database schema. They run on pull requests too, and the
  release waits for them.

### Transcripts by email (release 1.3.0-beta6, build `2026111000`)

#### Added
- **Learners get the transcript of a submitted video by email.** When AI feedback
  on a submitted video finishes, the learner gets a Moodle notification (new message
  provider `aifeedback`, popup and email on by default) with the transcript first and
  then the AI's comments, and a link to the AI feedback page. It is written in the
  learner's language. The transcript is sent even when the AI could not comment on it.
  Practice recordings send nothing, as their feedback appears on the page the learner
  is on.

#### Changed
- **The AI no longer waits for the video's conversion.** The sound is taken from the
  original upload while the conversion runs, so the transcript no longer waits for the
  conversion, which takes about as long as the video. On the test site (cron every
  minute, Moodle's default keep-alive) a 57-second video took 15 seconds from upload
  to notification, with the conversion running alongside. A lock keeps
  the task queued at upload and the one queued after the conversion from sending the
  same video twice.
- **Help texts describe submitted videos first.** *Give learners AI feedback on their
  speech*, *Also send submitted videos for AI feedback automatically*, the practice
  page's introduction and the note above the AI policy now say that learners submit
  a video and get its transcript by email, rather than that they upload audio files.

### Grading fixes (release 1.3.0-beta5, build `2026110204`)

#### Fixed
- **Report and print page.** With no fairness bonus in use they said "Total Score 90 +
  Self Fairness Bonus 0 + Peer Fairness Bonus 0 = Final Score 0". The bonuses and the
  final score now appear only for a bonus that is switched on. The print page also
  left out the self fairness bonus; it now shows the same parts as the report.
- **The gradebook kept an old grade when the total fell to 0.** It now follows the
  total down to 0. A learner with no assessment that counts still gets no grade, and
  a grade whose assessments have stopped counting is cleared.
- **Delayed Teacher Grade did not apply to Moodle's gradebook.** The learner could read
  the score there while the activity's pages hid it. The grade is now hidden from the
  learner until they have self-assessed; the teacher still sees it in the grader
  report. With Moodle's default settings the learner's course total shows "-" for that
  time, because it contains a hidden grade. Changing the
  setting applies to the grades already there, and the upgrade queues an ad-hoc task
  (`regrade_activity`) per activity to apply this to existing grades at the next cron run.

### AI feedback on submitted videos (release 1.3.0-beta4, build `2026110203`)

#### Added
- **Submitted videos get AI feedback automatically.** The new activity setting
  *Also send submitted videos for AI feedback automatically* (`aifeedbackauto`,
  on by default) sends a learner's submitted video through the same transcription
  and AI as the practice page. This needs ffmpeg, like video conversion.
  - Only the sound is sent: ffmpeg extracts it first, so the picture stays on the
    site and the 25 MB limit applies to the audio, not to the video.
  - It runs only for learners who have accepted the AI usage policy. Others get it
    when they accept. The site setting *Count uploads by teachers as accepted* (off
    by default) also sends a video a teacher submits for a learner who has not
    accepted. Nothing is recorded as accepted on the learner's behalf, so they still
    have to accept to use the practice page. The new column
    `videoassessment_video_assocs.teacherupload` marks those videos.
  - The teacher's overview counts them from the start, for example "2 (of which 1
    being analysed by AI)", and shows videos waiting for the learner's acceptance.
  - It runs once per video and learner, in an ad-hoc task, so feedback appears after
    the site's next cron run. The new column
    `videoassessment_aifb_attempts.videoid` links the attempt to the video.
  - The attempt is labelled *From the submitted video* on the AI feedback page.
  - External video links are not analysed. A restore sends nothing to the AI.
  - A video with no readable sound leaves a failed attempt with a message.
  - Deleting a video, or resetting a learner's submission, deletes the attempts made from it.

#### Fixed
- **Activity settings could not be saved behind a web application firewall.** The
  placeholders of the default notification e-mails began with "[[insert", which
  OWASP CRS rule 942360 takes for SQL, so saving the activity form answered 403. They
  are now `[[assignment name]]`, `[[current date]]`,
  `[[link to student page to view assessment]]` and `[[link to self-assessment page]]`.
  The upgrade renames them in stored templates. The old names still work in mails.
- **The page stayed on "Converting" after the video was ready.** The scores page
  now reloads every 15 seconds while a video is converting, unless a dialogue is open
  or the user is typing.
- **Video conversion now runs in cron and needs it.** Conversion used to run in a
  background web request (`bulkupload/async.php`, now removed), where a memory limit
  such as LiteSpeed's 1 GB makes ffmpeg fail with "Error while opening encoder" even
  with few threads. The new ad-hoc task `convert_uploaded_video` runs it for every
  upload path. Videos appear after the site's next cron run, so run cron every
  minute, as Moodle recommends. A failure is final and shown to the user.
- **An unconverted video could look ready.** Once an activity held any other
  video, the file API returned the area's folder for a video with no file name, so
  the video was listed with no file behind it and no "converting" notice appeared.
- **A failed video conversion looked as if nothing had been uploaded.** Videos
  that are not converted are not listed, so a teacher who uploaded for a learner
  saw no change at all, and a learner was told "being converted" forever. The
  scores table now shows *Converting...* or *Conversion failed* next to the upload
  button for the teacher and the learner, and the upload page and the learner's
  page show the same as a notice. A conversion counts as failed when it left an
  error, when its source file is gone, or when it has not finished after an hour.

### Language packs (release 1.3.0-beta3, build `2026110200`)

Text written directly in the code stayed in English whatever the user's
language; it now comes from the language packs.

#### Fixed
- **Text moved to the language packs (English and Japanese):** the peer
  assignment messages, the bulk upload status labels, the "Create or select
  rubric" heading, "General Comments", the Peer / Teacher / Self labels on the
  mobile comments, "Notify student", "Delete video", "Save and return to
  settings", the submission status heading, the 0-100 grade error, the embedded
  video title and the name of the rubric worksheet in the export.
- **The heading on the advanced grading page changes in every language.** It
  was compared with the English text "Advanced grading", so it never changed in
  a translated site.
- **Japanese:** the 38 strings that were missing are translated.
- **"Processing recording..." label on iOS.** The string did not exist, so the
  button kept showing "Stop Recording" while the file was processed.

#### Changed
- Capitalisation: "save and return to settings", "notify student" and
  "Delete Video" are now "Save and return to settings", "Notify student" and
  "Delete video".

#### Added
- `tests/lang_test.php` fails when the English and Japanese packs have different
  keys or placeholders, or when the code uses a string that does not exist.

#### Known limitations
- Technical details appended to recording errors, such as "(recorder failed to
  start ...)", stay in English for support purposes.

### AI speech feedback, stage 1: audio only (release 1.3.0-beta2, build `2026102700`)

Agreed at the October 2026 meeting: the first year of AI feedback works on
audio only, so no video leaves the site. 1.3.0-beta (build `2026102601`)
was tried on the demo site with real AWS services on 2026-10-26; beta2
fixes what that run showed and adds course backups (see *Changed in
1.3.0-beta2* below). It also fixes older backup and restore bugs that
affect every activity, not only AI feedback (*Fixed in 1.3.0-beta2*).

#### Added
- **AI speech feedback page.** When the activity setting *Give learners AI
  feedback on their speech* is on, learners record themselves in the
  browser (audio only) or upload an audio file. The recording is
  transcribed and the site's AI provider comments on the transcript: the
  learner's own words are shown with good phrases (S1, S2...) and weak
  phrases (I1, I2...) marked, followed by the numbered comments, a
  suggested rewording, a next step, and a checklist of the teacher's
  target words. Learners can retry as often as they like; practice does
  not change any grade.
- **Teacher settings:** task and criteria for the AI, target words (checked
  exactly by the module, not by the AI), language spoken, language of the
  feedback (default: each learner's own language).
- **Teacher overview** of every learner's attempts, feedback ready and
  feedback read, with each attempt's recording, transcript and feedback,
  for following engagement.
- **Site settings** for the transcription service: any OpenAI-compatible
  `/audio/transcriptions` endpoint (OpenAI, a gateway, or a self-hosted
  Whisper server), API key and model. With OpenAI's endpoint and no key
  of its own, the key of Moodle's OpenAI AI provider is reused; that key
  is never sent to another host.
- **Amazon Web Services option** (decided at the October 2026 meeting, so
  data goes through a service that does not train on it): the written
  feedback can come from **Amazon Bedrock** (Converse API; default model
  `jp.anthropic.claude-haiku-5-5`, which keeps requests in Japan) and the
  transcription from **Amazon Transcribe** (batch job through the site's S3
  bucket; the recording, the transcript file and the job are deleted as
  soon as the text is read). Both use one IAM access key set in the plugin
  settings; requests are signed with Signature Version 4 in the plugin, so
  no AWS SDK is needed. README.md lists the AWS resources and the IAM
  policy the key needs.
- New table `videoassessment_aifb_attempts`, file area `aifbaudio`, web
  services `mod_videoassessment_process_ai_feedback` and
  `mod_videoassessment_get_ai_feedback_status`, ad-hoc task
  `process_ai_feedback`.

#### Changed in 1.3.0-beta2
- **Overlapping quotes are marked.** When the AI quotes the same words as
  a strength and as an improvement (Claude Haiku 5.5 did so on the demo
  site despite being told not to), the shared words now carry both marks,
  in green over orange with a dashed underline, followed by both numbers.
  Before, the second quote was left unmarked and only its comment showed.
  A quote inside a longer one splits the longer mark around it, and a
  phrase that occurs twice is marked at the occurrence not yet taken.
- **Course backups include the attempts.** With user data, a backup now
  holds every attempt's transcript, feedback, status and times, and its
  recording (file area `aifbaudio`); restore maps them to the restored
  learners. An attempt that was being processed comes back queued and is
  processed again the next time the learner (or a teacher) opens it;
  nothing is sent to the AI during the restore itself. Without user data
  only the activity settings are copied, as before.
- The *Access key ID* and *Bedrock model* setting descriptions now say to
  allow a changed model in the IAM policy too, and to refuse the key from
  anywhere but the Moodle server, because AWS keys do not expire.
- **Moodle 5.3 is supported** (`$plugin->supported = [405, 503]`). The CI
  matrix adds `MOODLE_503_STABLE` and runs PostgreSQL 17, which Moodle 5.3
  requires; MariaDB 11.4 already met its minimum. Moodle 5.3 refuses to
  install a module that still declares `FEATURE_GROUPMEMBERSONLY`, which
  core has ignored since Moodle 2.8, so `videoassessment_supports()` no
  longer declares it.
- `aifeedbacklang` and `aitranscribelang` no longer declare `DEFAULT=""`.
  XMLDB printed a debugging message for it on every install. The database
  is unchanged (NOT NULL char columns still get the default `''`), so no
  upgrade step is needed.
- On Moodle 5.1 and later the teacher's detail of a failed AI request
  showed only the code (for example "429"), because 5.1 moved the reason
  to a separate field. It now shows the code and the reason on every
  version.

#### Fixed in 1.3.0-beta2 (backup and restore, all earlier releases)
- **Most activity settings were lost on restore.** The 1.1.8 backup held
  only 16 of the activity's 88 settings, so a restored or duplicated activity
  fell back to the defaults for, among others, the class and training
  assessments, the open, due and cut-off dates, the allowed video sources,
  the notification and reminder e-mails and their templates, the fairness
  bonuses and the pass grade. Every setting is now backed up. The dates
  move with the course start date like those of core activities.
- **Assessments lost their rubric.** Restore looked for
  `grade_items/grade_item` under the wrong path (`gradeitems/gradeitem`),
  so no grade item was restored, every restored grade pointed at item 0,
  and rubric fillings were not linked to anything. Grade items are now
  restored and mapped for core's grading restore, so the restored rubric
  fillings belong to the right learner and assessor again.
- **Peer assignments were not backed up**, although restore expected them.
- **Restored data that was left out:** the class and training parts of the
  aggregated grades (`gradebeforeclass`, `gradebeforetraining`,
  `passtraining`), the *notify student* flag of an assessment, the files
  attached to assessment comments, the files in the activity description,
  the report visits behind *New Report Available / Report Viewed* (1.2.0),
  and each video's `tmpname`. `tmpname` is `Youtube` for an external video
  link, so a restored link was taken for an uploaded file that does not
  exist and was not shown.
- **The training video is linked again** when user data is restored.
  Without user data the training video is not copied: it is stored with
  the learners' videos, and the restored activity has no training video.
- Rows whose learner or assessor is not part of the restore are skipped
  instead of being stored with user id 0, and every user referenced by
  videos, peers, assessments, aggregated grades and report visits is now
  annotated, so assessors who have left the course are kept.
- Backups made with earlier releases do not contain what they left out;
  restoring them still gives the defaults for those settings.

#### Design notes
- With *Moodle AI providers*, the written feedback goes through Moodle's AI
  subsystem (*Generate text*): the site admin chooses the provider (OpenAI
  or Azure OpenAI in Moodle 4.5) and every request is logged by Moodle.
  Moodle 4.5 has no Bedrock provider, so Bedrock is called directly.
  Either way learners must accept the site's AI usage policy before their
  first recording.
- Bedrock's speech-input models were tried for transcription first:
  Voxtral is listed with speech input but answers "Model does not support
  audio modality" in every region tried (October 2026), so Transcribe is
  used.
- A Transcribe job that has not finished after 4 minutes is not a failure:
  the attempt is queued again and the next try picks up the same job.
- Processing starts from the learner's browser right after the upload, so
  feedback usually appears within a minute; the ad-hoc task finishes any
  attempt the browser left (closed tab, time-out).
- Privacy: attempts, transcripts, feedback and recordings are declared,
  exported and deleted through the privacy API, and the transcription
  service is declared as an external location.

#### Known limitations
- The recorder needs a browser with MediaRecorder (current Chrome, Edge,
  Firefox, Safari); otherwise learners upload a file.
- Amazon Transcribe may use audio to improve AWS services unless the AWS
  organisation applies an AI services opt-out policy for Transcribe.
  Speech recognisers also tend to "correct" grammar slips (a test phrase
  "our team is build" came back as "our team has built"), so some errors
  never reach the feedback.

### Customer-requested 2026-07 fixes (release 1.2.0, build `2026101100`)

> **Upgrade note.** Report visits were not recorded before 1.2.0, so after
> upgrading every learner who already has peer or teacher feedback they
> can see is shown as **New Report Available** until they open their
> report once. A teacher score still held back by *Delayed Teacher Grade*
> is labelled only once the learner has self-assessed and can see it.

#### Added
- **#1 New Report Available / Report Viewed.** The scores table shows a
  yellow "New Report Available" label next to *See report* while a
  learner has feedback they have not opened yet, and a green check with
  "Report Viewed" once they have, for both the teacher and the learner.
  Visits are stored in the new table `videoassessment_report_views`
  (one row per learner and activity, `db/upgrade.php` step `2026101100`)
  by `mod_videoassessment\report_tracker`. A report counts as updated
  when a peer or teacher assessment is saved after the last visit; the
  learner's own self-assessment does not count, and a teacher
  assessment held back by *Delayed Teacher Grade* counts from the moment
  the learner self-assesses (when it becomes visible to them). Opening
  the report (or printing it) marks it as viewed; opening it also fires
  `\mod_videoassessment\event\report_viewed` with the learner as
  related user. The privacy provider declares, exports and deletes the
  new table.
- **#2 "Delete video / link and assessments" (teacher).** Once a video
  has been assessed, the teacher's re-upload / re-embed button is
  replaced by this button. After a confirmation dialog it deletes the
  learner's video or link (the file is kept only if another learner
  shares it), every self / peer / teacher / class assessment of it with
  rubric fillings and feedback files, the aggregated and gradebook
  grades, and the report visit, so the learner can upload again
  (`va::reset_submission()`, action `resetsubmission`).

#### Changed
- **#2 Video locked once assessed.** Learners and teachers can delete,
  re-upload or re-link a video freely until the first self, peer,
  teacher or class assessment is saved (`va::has_started_assessment()`).
  After that the learner's buttons disappear, and the upload page and
  the delete action refuse the change (also for pages opened before the
  assessment was saved). If the learner replaces the video while an
  assessor has the assess form open, the assessor's submission is not
  saved and they are asked to assess the current video (the form now
  carries the id of the video it was opened for).
- **#3 No self-assessment when Self weighting is 0%.** The learner's
  *First assess* / *Assess again* button is removed, the self-assessment
  URL redirects back with a notice, and the learner's thumbnail plays
  the video in a popup instead of opening the assess screen.
- **#4 Delayed Teacher Grade with Self weighting 0%.** There is no
  self-assessment to wait for, so the learner sees the teacher score
  straight away, and the total (for the teacher and the learner) appears
  once the teacher has assessed instead of never. With self-assessment in
  use the existing rule is unchanged. Peer assessors still never see the
  teacher score or the total. Help texts of *Self weighting* and
  *Delayed Teacher Grade* explain the 0% behaviour.
- **#5 Peers ⇒ Peer Assessors.** The column header of the peer
  assignment table on the activity settings page and on the Peers page
  now reads "Peer Assessors" (new string `peerassessors`).

#### Security
- A learner can no longer open another learner's report by changing the
  `userid` of `view.php?action=report`, nor print other learners'
  reports through `print.php` (without a `userid` it printed every
  learner's report).
- The report and the printed report no longer show a learner the
  teacher's score, comments and the total while *Delayed Teacher Grade*
  still hides the teacher's rubric from them (the printed report ignored
  the setting altogether).
- `action=deletevideo` now checks that the video belongs to the activity
  and, for learners, to themselves.

## [1.1.8] - 2026-06-28

### Added
- GitHub Actions workflow `moodle-ci.yml` running the Moodle Plugin CI matrix across
  Moodle 4.5 / 5.0 / 5.1 / 5.2 × MariaDB / PostgreSQL in parallel.
- `CHANGELOG.md` (this file) introduced for the Shinonome Labo fork.
- `.gitattributes` enforcing LF line endings on all first-party text files.

### Changed
- `version.php`: declare support for Moodle 4.5 LTS through 5.2 (`$plugin->supported = [405, 502]`),
  raise the minimum required Moodle version to 4.5 LTS (`$plugin->requires = 2024100700`),
  and set the release to `1.1.8 (Build: 2026062815)`.
- `README.md` refreshed for the 1.1.x release line: corrected the supported Moodle
  range (4.5 LTS – 5.2), added a current-version banner, noted PostgreSQL support,
  and replaced the inline change log with a pointer to `CHANGELOG.md`.
- Convert all first-party source files (PHP, JS sources, CSS, Mustache, YAML, Markdown,
  etc.) from CRLF to LF line endings.

### Security
- SSRF hardening of the external-video thumbnail fetch. `video_embed::thumbnail_url()`
  builds a PeerTube/Esup-Pod oEmbed endpoint from the (user-supplied) video host and
  requests it server-side. It now only fetches when the host is on the admin
  trusted-embed allowlist and forces https, and `oembed_thumbnail()` additionally
  rejects any host that resolves to a private or reserved address (loopback, RFC1918,
  link-local, ...), so a student-supplied link cannot be used to probe internal
  services.
- Pre-release security review (2026-06). Hardened content that is authored by one
  user and rendered in another user's session:
  - **Stored XSS — comments modal.** The "show all comments" web service
    (`mod_videoassessment_get_getallcomments`, `externallib.php`) now purifies
    grader feedback with `format_text()` instead of rendering it with
    `noclean => true`. Moodle's HTML Purifier keeps the `<video>` / `<audio>` /
    `<source>` tags recorded feedback needs while stripping injected script, so a
    peer/self grader can no longer land script in the assessed user's or teacher's
    session.
  - **Stored XSS — video filename.** The uploaded `originalname` is now escaped
    with `s()` on the teacher "Videos" management table (`classes/va.php`) — both
    the cell value and the (now quoted) YouTube link `href`.
  - **CSRF — bulk upload.** `bulkupload/ajax.php` now calls `require_sesskey()`
    before the state-changing upload / progress actions (the AMD uploader already
    sends `M.cfg.sesskey` with every request).
  - **iframe sandbox.** Dropped `allow-popups-to-escape-sandbox` from the external
    embed sandbox (`classes/renderer/renderer.php`) so a popup opened from a
    trusted embed can no longer escape into an un-sandboxed top-level window;
    `allow-forms`, `allow-top-navigation` and `allow-modals` remain withheld and
    `clipboard-write` is not granted.
- External-embed trusted-host allowlist (from the 2026-06-19 review) re-verified
  intact and fail-closed: host-agnostic providers (PeerTube, Esup-Pod, Opencast,
  generic embed) are gated by `videoassessment/trustedembedhosts`
  (`classes/video_embed.php::host_is_trusted()` / `default_trusted_hosts()`); an
  unlisted host degrades to a plain link instead of an iframe.

### Fixed (post-release testing)
- Mobile assess video aspect ratio (root fix). An external embed is an `<iframe>`
  with no intrinsic aspect ratio, so sizing it with `width:100%` + `height:auto` (and
  `assess.js` stripping its width/height attributes at runtime) stretched it into a
  horizontal banner ("728x90"). Sizing is now owned entirely by the `.video-wrap` box,
  which sets a fixed aspect ratio (16:9, or 9:16 for YouTube Shorts via `:has(.shorts)`)
  and has the player fill it absolutely — so YouTube, Vimeo, Opencast Paella and
  PeerTube all render correctly proportioned. The competing `assess.js` iframe rewrite
  was removed.
- Mobile assess video no longer disappears while its audio keeps playing. Focusing a
  rubric comment box called an `assess.js` handler that set the video container to
  `display:none`; an external iframe keeps its sound under `display:none`, so the video
  vanished but the audio continued. That handler is now a no-op — the sticky video band
  above the rubric already stays clear of the on-screen keyboard.
- Plugin CSS cache-busting: `view.css`, `assess.css` and `getHTMLMediaElement.css`
  are linked directly (outside Moodle's revved theme pipeline), so a phone kept the
  old stylesheet long after an upgrade — testers repeatedly saw the previous build's
  mobile layout (e.g. an off-screen-parked video band) until they hard-refreshed.
  The links now carry a `?v={plugin version}` query, so every release invalidates
  the browser cache automatically.
- Mobile grading: on the 採点 (Grading) tab the recording now stays **visible as a
  compact, height-capped band above the rubric** (2026-07 customer feedback: "the
  video used to be visible above the rubric" — graders watch while they score). The
  band **sticks to the top of the viewport (just under the tab bar) so it stays
  referenceable while the grader scrolls the rubric down** (further 2026-07 feedback).
  The 34vh cap keeps a tall portrait recording from burying the criteria, the 動画 tab
  still gives the video the full viewport, and playback continues across tab switches
  because the band is never display:none'd, parked or re-parented. Contract tests
  updated to pin the new visible-band behaviour.
- Mobile grading: the assess screen's mobile-portrait tab bar (動画 / 採点) defaulted
  to the Video tab, which parks the rubric off-screen — graders opened the page, saw
  only the video and read it as "the rubric doesn't show / can't grade on a phone".
  The first visit now lands on the Grading tab so the rubric is immediately visible;
  the video is one tap away and playback still continues across tab switches, and
  the user's last-picked tab is still remembered for reloads.
- Mobile grading: on a phone the rubric table is far wider than the viewport, so its
  right-hand levels and the score-input column overflowed off-screen and a teacher
  could not reach the cells to grade. `assess.css` now keeps the rubric within the
  viewport and lets it scroll horizontally (touch-friendly) below the 768px breakpoint.
- Opencast: a Tobira `/v/{id}` share link is now embedded via Tobira's iframe-safe
  player route `/~embed/!v/{id}` (the exact URL Tobira's own Share -> Embed dialog
  hands out; note the `!`). The `/v/{id}` page frame-busts inside an iframe ("This
  page can't be embedded") and `/~embed/v/{id}` without the `!` returns "Page not
  found", so `resolve_opencast()` rewrites to the correct form. The `/v/{id}` link is
  also matched when nested under a Tobira realm path (e.g.
  `/conferences/2021/summit/v/{id}`) -- the id alone identifies the video. It also
  recognises `/play/{id}`, the Paella and Theodul players.
- Feedback-video indicator: when grader feedback contains a recorded `<video>`, the
  report's General Comments now shows a localised "[See video]" play-icon primary
  (blue) button on **every device** (it previously only appeared on a phone, and the
  video was shown inline on desktop), so a student can always tell at a glance that a
  feedback video is waiting and tap to play it in a modal. A text-only comment keeps
  the "[See comment]" speech-bubble button (a phone teaser; full text inline on
  desktop), instead of the old opaque "...". The modal now renders the recording as a
  native `<video>` (`get_getallcomments` formats with `filter => false`, scoped by
  `.va-feedback-modal` CSS): the AJAX-injected content never gets a Video.js instance,
  so the old filtered "video-js" player collapsed to a broken sliver on desktop. No
  leaked `@@PLUGINFILE@@` URL teaser is shown for a video anymore.
- Untrusted external-embed hosts now show a clear notice instead of silently
  degrading to a bare link. When a host-agnostic provider's host is not on the
  `trustedembedhosts` allowlist, `video_embed::blocked_host()` distinguishes that
  case from an unrecognised URL and the renderer shows a warning ("host not on the
  trusted list"), a button to open the video in a new tab, and the admin path to add
  the host — rather than a plain link that looked like the player had failed.
- External-video thumbnails no longer render as a broken image. Externally-linked
  videos other than YouTube (Vimeo, PeerTube, Esup-Pod, Dailymotion, Opencast,
  generic embeds) had no thumbnail URL, so the score/overview and Videos tables
  emitted `<img src="">`. A shared `va::external_video_thumb()` helper now renders a
  quoted `<img>` only when a thumbnail exists and a neutral "External video"
  placeholder otherwise, and the misleading hard-coded "Video in Youtube" label is
  replaced by the localised `externalvideo` string. Vimeo links additionally fetch a
  real still via the public oEmbed endpoint (`vimeo_url::thumbnail_url()`, https +
  Vimeo-CDN-host validated, fail-safe to the placeholder on any network/parse error).
- Real thumbnails extended to the other providers via
  `video_embed::thumbnail_url()`: PeerTube and Esup-Pod are read through their oEmbed
  endpoints (`/services/oembed` and `/video/oembed/`; Esup-Pod's host-relative
  thumbnail is resolved against the video host), and Dailymotion uses its derivable
  static still. Thumbnails are vetted (https, served by the video host or a sub-domain)
  and fail-safe to the placeholder. Opencast/Tobira expose no thumbnail, so it keeps
  the placeholder.

### Fixed (customer-requested 2026-04 fixes)
- **#7** Smartphone UX hardening for the assess screen. SGU's
  recordings showed two concrete iOS problems: the floating video
  container slid under the Home indicator, and tapping a per-criterion
  `.remark textarea` (or the final feedback editor) pushed the focused
  field behind the on-screen keyboard. Two new rules in `assess.css`:
  (a) the floating / sticky video container now reserves the iOS
  safe-area insets via `padding: env(safe-area-inset-*, 0)`, and
  (b) every focusable feedback field has a `scroll-margin-top` /
  `scroll-margin-bottom` of `35vh`, so the browser's implicit
  `scrollIntoView()` on focus keeps the field above the keyboard.
  The contract is pinned by `tests/mobile_ui_test.php` (three
  data-driven assertions on the CSS file content).
- **#8** Honour `$CFG->preventexecpath` on the FFmpeg / MP4Box admin
  settings, in the spirit of upstream PR #58 by Adam Jenkins. Both
  `admin_setting_configtext_ffmpegcommand::validate()` and
  `admin_setting_configtext_mp4boxcommand::validate()` now refuse any
  change from the Web UI when the global flag is set, returning a
  localised "this executable path is locked" message
  (`admin_settings_executable_locked`, en + ja). The renaming of
  setting keys to the `videoassessment/X` style proposed in the same
  upstream PR is intentionally deferred (it would require a
  `db/upgrade.php` migration of every site's existing config). The
  install-time FFmpeg auto-detection from upstream PR #57 (Hipjea /
  fondation-unit) is also tracked for a follow-up: the security
  surface it touches is already hardened by the
  `mod_videoassessment\admin\command_validator` introduced in #9.
  Smoke test in `tests/admin/preventexecpath_test.php`.
- **#12** Add a "Finish making rubric → Go to assess" navigation
  button on the rubric edit screen. The page is owned by Moodle core
  (`/grade/grading/form/rubric/edit.php`), so the button is injected
  via a Moodle 4.5+ hook callback registered in `db/hooks.php`. The
  callback `\mod_videoassessment\hook_callbacks::inject_finish_rubric_button`
  fires on every page render, calls
  `rubric_navigation::is_videoassessment_rubric_edit_url()` to scope
  the injection, and queues the AMD module
  `mod_videoassessment/finish_rubric_button` only when the page is the
  rubric edit form for a videoassessment activity. URL classification
  + assess-page URL building live in `\mod_videoassessment\rubric_navigation`,
  exercised by 7 data-driven tests in `tests/rubric_navigation_test.php`.
  New language string `finishmakingrubric` (en + ja).
- **#6** Videos recorded inside the teacher's "Feedback Box" editor are
  preserved through the display pipeline. Both `view.php`'s
  `getallcomments` AJAX branch and `classes/print_page.php`'s comment
  rendering now pass `noclean => true` to `format_text()` so the HTML5
  `<video>` / `<source>` markup produced by Moodle's recordrtc
  Atto/Tiny plugin survives the purifier pass. Without this flag the
  cleaner stripped the media tags, leaving teacher feedback visible
  but unplayable. The contract is pinned by
  `tests/feedback_video_display_test.php`, which feeds an
  `@@PLUGINFILE@@` placeholder through the rewrite + format pipeline
  and asserts that the resulting HTML still contains both `<video>`
  and `<source>` tags pointing at `/mod_videoassessment/submissioncomment/`.
- **#13** Live "current grade in gradebook" display on the assess
  screen. The `\mod_videoassessment\rubric_total` calculator computes
  `total / max / percentage` from a snapshot of selected rubric levels
  (covered by `tests/rubric_total_test.php`); the new
  `mod_videoassessment/live_grade_total` AMD module mirrors the same
  math client-side and refreshes a `[data-vassmt-live-grade]`
  indicator next to the saved score every time a rubric cell is
  clicked. `va::view_assess()` requires the new module, and
  `classes/form/assess.php` injects the indicator span into the
  `Current grade in gradebook:` cell.
- **#3** Cap in-browser recording at 2 minutes and surface the limit on
  the radio label. The new `\mod_videoassessment\recording` helper is
  the single source of truth for the duration cap (120 seconds, 2
  minutes); `amd/src/record.js` reads the same constant via a hard-
  coded mirror, starts a `setTimeout` when recording begins, and calls
  `finishRecording()` automatically when the cap is reached. The
  English `recordnewvideo` label gains a `(max. length 2 minutes)`
  suffix; the Japanese label is updated to「新しい動画を録画(最大録画時間: 2分)」.
  `tests/recording_test.php` pins both the cap value and the label
  contract.
- **#2** Replace the single site-level `videoassessment_preventvideouploads`
  toggle with three independent allow-flags that mirror the
  per-activity "Video submissions" group:
  - `allowexternallinks` (default ON) - controls the YouTube / Vimeo /
    esup-portail / generic external link channel.
  - `allowvideouploads` (default ON) - controls direct file uploads.
  - `allowvideorecording` (default ON) - controls in-browser recording.
  `mod_form.php` reads each flag and locks the matching activity
  checkbox when the corresponding site flag is OFF. `db/upgrade.php`
  derives the new flags from the legacy `preventvideouploads` value at
  the new savepoint `2026050200`, preserving each existing site's
  effective behaviour without administrator intervention. New language
  strings (`fileuploadlinks` / `allowexternallinks` / `allowvideouploads`
  / `allowvideorecording` and their `_help` variants) are added in en
  and ja in the correct alphabetical position.
- **#4** YouTube Shorts compatibility. The new
  `\mod_videoassessment\youtube_url` helper extracts the canonical
  11-character video id from any common YouTube URL form (standard
  `?v=`, `youtu.be/`, `/shorts/`, `/embed/`, mobile `m.`, no-cookie),
  reports `is_shorts()`, and yields the canonical thumbnail and
  embed URLs (with optional GDPR-friendly `youtube-nocookie.com`
  host). `va::view_upload_video()` now routes through
  `youtube_url::extract_id()` instead of the legacy
  `explode('=', $url)`, so portrait-mode Shorts URLs no longer break
  when a learner submits one. The change is covered by data-driven
  tests in `tests/youtube_url_test.php` (12 URL forms exercised).
- **#1** Generalise the wording of the upload / link UI so it no longer
  implies YouTube exclusivity. The English strings `allowyoutube` (now
  "Allow external video links (e.g. YouTube)"), `uploadingvideo`
  ("Upload / link video"), `uploadvideo` ("Upload / link a video"),
  `reuploadvideo` and `uploadyoutube` ("Insert External Video Link")
  are updated, and the `recordnewvideo_help` paragraph now reflects
  YouTube Shorts support and explicitly mentions Vimeo and
  esup-portail/Pod as additional accepted hosts. The Japanese (`ja`)
  translations are kept in sync, with new `allowyoutube` /
  `allowyoutube_help` entries inserted in the correct alphabetical
  position so the LangFilesOrdering sniff stays clean.
- **#5** Replace the random peer-assignment algorithm in
  `va::get_random_peers_for_users()` with a load-balancing pass that
  tracks how often each user has already been chosen and always picks
  the candidate with the lowest count (random tiebreak). The previous
  algorithm only ensured that *each user received* `numpeers` peers,
  which meant some users were *chosen as* a peer many more times than
  others. The new contract -- every user is chosen within ±1 of the
  expected mean -- is pinned by `tests/peer_assignment_test.php`.
  Non-student-role exclusion in `assign_random_peers()` was already
  correct and is left untouched.
- **#10** Emit fine-grained logstore events from the Video Assessment
  workflow. Four new event classes are introduced under
  `\mod_videoassessment\event\`:
  - `video_uploaded` (CRUD c, edulevel participating) - triggered from
    `bulkupload/lib.php::video_data_add()` and
    `youtube_video_data_add()` whenever a row is inserted into
    `videoassessment_videos`.
  - `peer_review_submitted` (CRUD c) - triggered from `va.php` when a
    self / peer / class rubric is saved.
  - `grade_assigned` (CRUD u, edulevel teaching) - triggered from
    `va.php` when a teacher persists a rubric grade.
  - `report_viewed` (CRUD r) - triggered from `print.php` when the
    activity report screen is rendered.
  Each class extends `\core\event\base`, declares its `objecttable`,
  and is exercised by `tests/event/event_test.php` (data-driven sanity
  + `redirectEvents` capture).
- **#9** Harden the FFmpeg / MP4Box command admin settings against shell
  injection. A new `mod_videoassessment\admin\command_validator` class
  enforces an allow-list of characters, requires `{INPUT}` and `{OUTPUT}`
  placeholders to appear exactly once on FFmpeg commands, and requires the
  first token to be the expected binary (ffmpeg or MP4Box). The previous
  validator merely checked that placeholders appeared after the literal
  "ffmpeg" string, which let an administrator add `;`, `&&`, `|`, `$( )`
  or backticks and have them executed via `strtr()` + the shell.
  `tests/admin/command_validator_test.php` exercises the validator with
  data-providers for both safe forms and a battery of injection patterns.
- **#11** Rename the `order` column on the `videoassessment` table to
  `sortorder`. `order` is a PostgreSQL reserved keyword, which caused
  `$DB->update_record('videoassessment', ...)` to fail with
  `ERROR: syntax error at or near "order"` on PostgreSQL deployments
  (originally reported by SGU after migrating from MariaDB to PostgreSQL).
  An idempotent `rename_field()` migration is added at version
  `2026050100`. New regression test `tests/schema_test.php` enumerates
  every plugin-owned table and asserts no column collides with
  PostgreSQL's reserved keywords.

### Removed
- `templates/course_options.mustache` and `templates/section_options.mustache`.
  These partial templates emitted bare `<option>` elements and could not pass
  Moodle's mustache HTML5 lint. The two AJAX endpoints in `view.php` now build
  the option list inline with `html_writer::tag()`; the JSON response shape is
  unchanged so client-side code does not need to be updated.

### Fixed
- **CI strictness**: reduce remaining 77 PHPCS warnings (62 LineLength.TooLong on legacy
  SQL/HTML construction, 5 InlineComment.NotCapital, 5 InlineComment.InvalidEndChar,
  2 PSR2.Classes.PropertyDeclaration underscore-prefix, 2 Squiz.PHP.CommentedOutCode,
  1 moodle.Files.MoodleInternal.MoodleInternalNotNeeded) down to **0** by wrapping long
  lines, dropping unused `protected $_videoassessmentinstance` / `private $_name` form
  fields, deleting two stale commented-out blocks, removing the redundant MOODLE_INTERNAL
  guard from `lib.php` (already has `define()` side-effects), and fixing inline-comment
  capitalisation. Tighten `moodle-plugin-ci codechecker` from `--max-warnings 100`
  to `--max-warnings 0`.
- **CI strictness**: clean up the AMD `amd/src/*.js` modules so `moodle-plugin-ci grunt
  --max-lint-warnings 0` passes. Errors fixed: parse error in `assess.js` (orphan `try {`
  with no matching `catch`); unused `redirectField`/`submitButton2` in `mod_form.js`;
  unused `index` parameters in `assess.js`; max-len in `peer_assignment.js`. Legacy
  patterns (`M.str` lookups, `init_*` snake_case public APIs, `alert()`/`confirm()`
  without Notification module) suppressed at file level via `/* eslint-disable */`
  directives so the Moodle 4.5–5.2 contract is preserved while CI runs strict. The
  third-party `getHTMLMediaElement.js` (already in `thirdpartylibs.xml`) carries a
  whole-file disable so local linters running outside Grunt also pass.
- **CI strictness**: drop `continue-on-error: true` from the phpcpd, phpmd, and Grunt
  steps in `.github/workflows/moodle-ci.yml` so the matrix fails on any non-zero exit
  code. The full job now goes through phplint → phpcpd → phpmd → codechecker → phpdoc
  → validate → savepoints → mustache → grunt → phpunit → behat with no soft-fail
  intermediaries.
- Complete the PHPDoc `@param` list of `mod_videoassessment\va::get_courses_managed_by`
  (added the missing `$catid` parameter) and reorder the `@param` entries of
  `mod_videoassessment\va::get_peers_sort` to match the function signature.
- `db/upgrade.php`: reorder the upgrade blocks so that version `2020091702`
  (videoassessment_grades.isnotifystudent) comes before `2020091703`, matching
  Moodle's expectation of chronologically ordered savepoints.
- `db/upgrade.php`: consolidate six separate `if ($oldversion < 2022080801) { ... }`
  blocks into a single block with one terminating `upgrade_mod_savepoint()` call,
  removing the "5 missing savepoint" errors flagged by Moodle Plugin CI.
- `lang/en/videoassessment.php` and `lang/ja/videoassessment.php`: sort all
  `$string` entries case-sensitively by key (matches the order expected by the
  Moodle `LangFilesOrdering` sniff) and de-duplicate five accidentally-repeated
  keys in the Japanese translation. The set of available language keys is
  unchanged; only the ordering and the duplicate occurrences were normalised.

### Planned (tracked by 2026-04 fix list)
The items below are planned and tracked but **not yet implemented**.
Each will be moved to **Added / Changed / Fixed / Removed / Security** as they land.

- **#1** Wording changes: replace YouTube-specific labels with generic “external video link” wording in settings and the assessment screen, with optional GDPR-friendly Cookie suppression (`youtube-nocookie`, Vimeo `dnt`).
- **#2** Site administration: replace the single `Prevent video uploads` toggle with three checkboxes (`Allow external video links`, `Allow video uploads`, `Allow video recording`) and migrate existing sites.
- **#3** Bug: `Record Video` not working correctly; document and surface the recording time limit (e.g. `Record New Video (max. length 2 minutes)`).
- **#4** YouTube Shorts compatibility (portrait videos), real video thumbnails (replacing the grey placeholder), and an educator advisory note about recording in landscape.
- **#5** Bug: random peer assignment must distribute each student equally and exclude users who do not have only the student role.
- **#6** Bug: videos recorded inside the feedback box editor (teacher → student) do not play back correctly.
- **#7** UX: smartphone layout fixes for the floating video size and the comment / final-feedback boxes.
- **#8** Merge French team’s two FFmpeg-related pull requests.
- **#9** Security: harden the FFMPEG / MP4Box command settings against command injection; remove MP4Box if unnecessary.
- **#10** Add precise Moodle events (`video_uploaded`, `peer_review_submitted`, `grade_assigned`, `report_viewed`, …) for the standard log store.
- **#11** Bug: rename the reserved `order` column to `sortorder` to fix the PostgreSQL fatal error in `mod_videoassessment\task\automatic_file_deletion`, and audit overall PostgreSQL compatibility.
- **#12** UX: add a “Finish making rubric” button on the rubric editor that navigates to the assessment screen.
- **#13** UX: live-update the `Current grade in gradebook:` total on the scoring screen as rubric cells are selected, before the user clicks **Save Changes**.

---

## [1.0.5] - 2026-01-30

Baseline release inherited from upstream (`BM373/moodle-mod_videoassessment`,
build `2026013000`, `$plugin->supported = [400, 403]`).
This entry summarises the upstream state at the time the Shinonome Labo
fork was created; pre-fork history is preserved in the upstream repository.

[Unreleased]: https://github.com/ShinonomeLabo/moodle-mod_videoassessment/compare/v1.1.8...HEAD
[1.1.8]: https://github.com/ShinonomeLabo/moodle-mod_videoassessment/compare/v1.0.5...v1.1.8
[1.0.5]: https://github.com/ShinonomeLabo/moodle-mod_videoassessment/releases/tag/v1.0.5
