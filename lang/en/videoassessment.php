<?php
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
 * Video assessment
 *
 * @package    mod_videoassessment
 * @copyright  2024 Don Hinkleman (hinkleman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['Reembedthelink'] = 'Re-embed the link';
$string['accepteddifference'] = 'Accepted difference in scores';
$string['accepteddifference_help'] = 'Accepted difference in scores. Default 20%. Here the acceptable range, or \'difference\' can be set for students\' scores, compared to
pre-entered teacher scores. If the student score lies outside the acceptable difference for any criterion on the rubric, they fail the Training Pre-test and must take it again.';
$string['additionalassessmentbyteacher'] = 'Additional assessment by teacher';
$string['addmember'] = 'Add a member';
$string['addpeer'] = 'Add peer...';
$string['addpeergroup'] = 'Add a peer group';
$string['addprefixtolabel'] = 'Add Prefix to Label Name';
$string['addsuffixtolabel'] = 'Add Suffix to Label Name';
$string['admin_settings_executable_locked'] = 'This executable path is locked by the site administrator ($CFG->preventexecpath = true) and cannot be changed from this form.';
$string['advancedgradingmethodsgroup'] = 'Create or Select rubric';
$string['advancedgradingmethodsgroup_help'] = 'For video assessment, do not change the default settings here for "Grading Method". All settings use rubric, because that is the best method of performance assessment. If you change the settings, the video assessment system may not work.';
$string['advancedoptions'] = 'Advanced options';
$string['after'] = 'After';
$string['afterduedateevery'] = 'after due date, every';
$string['aftergrade'] = 'After grade';
$string['afterlabel'] = 'After';
$string['aftermarks'] = 'After scores';
$string['afterpeer'] = 'After - peer';
$string['afterself'] = 'After - self';
$string['afterteacher'] = 'After - teacher';
$string['aftervideo'] = 'After video';
$string['aifb_attempt'] = 'Attempt {$a}';
$string['aifb_attempts'] = 'Your attempts';
$string['aifb_attemptscount'] = 'Attempts';
$string['aifb_back'] = 'Back to all learners';
$string['aifb_backtoactivity'] = 'Back to the activity';
$string['aifb_count_analysing'] = '{$a->total} (of which {$a->analysing} being analysed by AI)';
$string['aifb_count_consent'] = 'Submitted videos waiting for the learner to accept the AI policy: {$a}';
$string['aifb_disclaimer'] = 'This feedback is written by AI from an automatic transcript and can be wrong. Your teacher\'s assessment is what counts.';
$string['aifb_donecount'] = 'Feedback ready';
$string['aifb_email_intro'] = 'Your video for "{$a->activity}" in {$a->course} has been transcribed. This is what you said, as the transcription heard it.';
$string['aifb_email_link'] = 'The passages the AI refers to are marked in your transcript on the AI feedback page:';
$string['aifb_email_nofeedback'] = 'The AI could not comment on your speech this time. You can try the analysis again on the AI feedback page:';
$string['aifb_email_quote'] = '"{$a}"';
$string['aifb_email_subject'] = 'Transcript of your video: {$a}';
$string['aifb_error_analyse'] = 'The AI could not comment on your recording. Please try again later.';
$string['aifb_error_badresponse'] = 'The AI\'s answer could not be read. Please try again.';
$string['aifb_error_emptytranscript'] = 'No speech was found in the recording. Check your microphone and try again.';
$string['aifb_error_format'] = 'This file type cannot be used. Please upload one of: {$a}.';
$string['aifb_error_noaudio'] = 'No sound could be read from the submitted video.';
$string['aifb_error_noaws'] = 'The AWS access key, secret key or region is missing in the plugin settings.';
$string['aifb_error_nofile'] = 'No recording was received. Please try again.';
$string['aifb_error_notranscriber'] = 'Transcription is not set up on this site.';
$string['aifb_error_toolarge'] = 'The recording is too large (25 MB at most). Please make it shorter.';
$string['aifb_error_transcribe'] = 'Your recording could not be transcribed. Please try again later.';
$string['aifb_firstattempt'] = 'First attempt';
$string['aifb_fromvideo'] = 'From the submitted video';
$string['aifb_improvements'] = 'What to improve';
$string['aifb_intro'] = 'Here you read the AI\'s feedback on your speech. When you submit a video in this activity, its sound is transcribed, the AI marks what went well and what to improve, and you also get the transcript by email. To practise, record yourself (audio only) or upload an audio file, and try again as many times as you like.';
$string['aifb_keywords'] = 'Target words';
$string['aifb_lastattempt'] = 'Last attempt';
$string['aifb_learner'] = 'Learner';
$string['aifb_maxlength'] = 'Recording stops automatically after {$a} minutes.';
$string['aifb_nextstep'] = 'Next time:';
$string['aifb_noattempts'] = 'No attempts yet.';
$string['aifb_nomic'] = 'This browser cannot record here (no microphone or no permission). You can upload an audio file instead.';
$string['aifb_notenabled'] = 'AI speech feedback is not turned on for this activity.';
$string['aifb_notfound'] = '(not marked in the transcript)';
$string['aifb_notused'] = 'not used';
$string['aifb_open'] = 'Practise with AI speech feedback';
$string['aifb_openteacher'] = 'AI speech feedback: learners\' attempts';
$string['aifb_overview'] = 'Learners\' attempts';
$string['aifb_policyintro'] = 'Before your first recording, please read and accept the site\'s AI usage policy.';
$string['aifb_policyvideonote'] = 'After you accept, your submitted video is also sent for AI feedback, and you get its transcript and the AI\'s comments by email. Only its sound is sent.';
$string['aifb_record'] = 'Start recording';
$string['aifb_recordagain'] = 'Record again';
$string['aifb_retry'] = 'Try the analysis again';
$string['aifb_send'] = 'Send for feedback';
$string['aifb_sending'] = 'Sending your recording...';
$string['aifb_showfeedback'] = 'Show the feedback';
$string['aifb_sitenotready'] = 'AI speech feedback is not set up on this site yet. A site administrator needs to choose and configure the AI for written feedback and the transcription service (Site administration > Plugins > Activity modules > Video assessment). With "Moodle AI providers", a provider with the "Generate text" action must also be enabled under Site administration > General > AI.';
$string['aifb_sitenotready_learner'] = 'AI speech feedback is not available yet. Please ask your teacher.';
$string['aifb_status_done'] = 'Feedback ready';
$string['aifb_status_failed'] = 'Failed';
$string['aifb_status_processing'] = 'Analysing';
$string['aifb_status_queued'] = 'Waiting';
$string['aifb_stillrunning'] = 'Your recording is still being transcribed.';
$string['aifb_stop'] = 'Stop';
$string['aifb_strengths'] = 'What went well';
$string['aifb_submitted'] = 'Recording received. Analysing it now.';
$string['aifb_suggestion'] = 'Try:';
$string['aifb_summary'] = 'Overall';
$string['aifb_targetwords'] = 'Try to use these words and phrases';
$string['aifb_task'] = 'Your task';
$string['aifb_transcript'] = 'What you said';
$string['aifb_tryityourself'] = 'Try it yourself';
$string['aifb_upload'] = 'Or upload an audio file';
$string['aifb_uploadsend'] = 'Upload and get feedback';
$string['aifb_used'] = 'used';
$string['aifb_viewattempts'] = 'View';
$string['aifb_viewedcount'] = 'Feedback read';
$string['aifb_working'] = 'Transcribing and analysing the recording. This usually takes less than a minute; the page updates by itself.';
$string['aifbteacherconsent'] = 'Count uploads by teachers as accepted';
$string['aifbteacherconsent_desc'] = 'When a teacher submits a video for a learner, send its sound for AI feedback even if the learner has not accepted the AI usage policy. The learner still has to accept it to use the practice page. Check that this fits the data policy of your institution.';
$string['aifeedback'] = 'AI speech feedback';
$string['aifeedbackauto'] = 'Also send submitted videos for AI feedback automatically';
$string['aifeedbackauto_help'] = 'When a video file is submitted, its sound is taken out and sent for AI feedback at the site\'s next cron run, without waiting for the video to be converted. The learner gets the transcript and the AI\'s comments by email (a Moodle notification, so the learner\'s notification preferences apply), and they also appear on the AI feedback page. Only the audio is sent. Learners who have not accepted the AI usage policy yet get it when they accept, unless the site counts uploads by teachers as accepted. External video links are not analysed. Every submitted video adds transcription and AI costs. Turn this off to use AI feedback only on the practice page.';
$string['aifeedbackenable'] = 'Give learners AI feedback on their speech';
$string['aifeedbackenable_help'] = 'When a learner submits a video, its sound is transcribed and the site\'s AI marks what went well and what to improve, based on the task and target words below. The learner gets the transcript and the AI\'s comments by email, usually within a minute of the upload, and can read the transcript with those passages marked on the AI feedback page. Only the sound is sent, never the picture. On the same page, learners can also practise by recording themselves as often as they like. This feedback does not change any grade.';
$string['aifeedbackengine'] = 'Written feedback from';
$string['aifeedbackengine_bedrock'] = 'Amazon Bedrock (AWS settings below)';
$string['aifeedbackengine_coreai'] = 'Moodle AI providers (Site administration > General > AI)';
$string['aifeedbackengine_desc'] = 'Moodle AI providers uses whichever provider has the "Generate text" action enabled, and every request is logged there. Amazon Bedrock calls the model set below directly with the AWS key below; Moodle 4.5 has no Bedrock provider of its own.';
$string['aifeedbackinstructions'] = 'Task and criteria for the AI';
$string['aifeedbackinstructions_help'] = 'Describe the task and what good speech looks like, for example: "A 2-minute self-introduction. Use an introduction, three points and a conclusion. Check past-tense verbs." The AI judges the transcript against this, and learners see it above the recorder.';
$string['aifeedbackkeywords'] = 'Target words and phrases';
$string['aifeedbackkeywords_help'] = 'Words or phrases learners should use, one per line or separated by commas (for example: firstly, in addition, in conclusion). Their use is checked exactly by the module, not by the AI, and shown as a checklist.';
$string['aifeedbacklang'] = 'Language of the feedback';
$string['aifeedbacklang_help'] = 'The language the AI writes its comments in. By default each learner gets feedback in their own Moodle language.';
$string['aifeedbacklang_learner'] = 'Each learner\'s own language';
$string['aifeedbacksettings'] = 'AI speech feedback';
$string['aifeedbacksettings_desc'] = 'Learners\' recordings are turned into text by the transcription service, and an AI model comments on the text. Only audio is sent, never video. Check that the services\' terms suit your institution\'s data policy.';
$string['aitranscribeapikey'] = 'Transcription API key';
$string['aitranscribeapikey_desc'] = 'Key sent to the transcription endpoint. Leave empty to reuse the key of the OpenAI AI provider; that key is only used when the endpoint is api.openai.com.';
$string['aitranscribeendpoint'] = 'Transcription endpoint';
$string['aitranscribeendpoint_desc'] = 'An OpenAI-compatible speech-to-text endpoint (POST /audio/transcriptions). Use OpenAI\'s, a gateway, or a Whisper server run by your institution.';
$string['aitranscribelang'] = 'Language spoken';
$string['aitranscribelang_auto'] = 'Detect automatically';
$string['aitranscribelang_help'] = 'The language learners speak in their recordings. Setting it makes transcription more accurate, especially for short recordings.';
$string['aitranscribemodel'] = 'Transcription model';
$string['aitranscribemodel_desc'] = 'Model name sent to the endpoint, for example whisper-1 or gpt-4o-transcribe.';
$string['aitranscribeservice'] = 'Transcription service';
$string['aitranscribeservice_aws'] = 'Amazon Transcribe (AWS settings below)';
$string['aitranscribeservice_desc'] = 'Amazon Transcribe needs an S3 bucket: the recording is uploaded there, transcribed, and the recording, the transcript file and the job are deleted as soon as the text has been read.';
$string['aitranscribeservice_openai'] = 'OpenAI-compatible endpoint';
$string['allowexternallinks'] = 'Allow external video links';
$string['allowexternallinks_help'] = 'When enabled site-wide, activity admins may allow students and teachers to paste links to externally-hosted videos. Supported platforms include YouTube, Vimeo, PeerTube instances (such as Tubes), Esup-Pod, Dailymotion, Opencast, Canal-U and Ubicast Nudgis, plus any platform whose share dialog gives an embed link.';
$string['allowstudentpeerselection'] = 'Allow students to select peers';
$string['allowstudentpeerselection_help'] = 'If enabled, students can select peer partners by themselves.';
$string['allowstudentupload'] = 'Students can upload videos';
$string['allowstudentupload_help'] = 'If enabled, students can upload videos one by one. Bulk upload is available only for teachers in the "Advanced options" section.';
$string['allowvideorecord'] = 'Allow video recording';
$string['allowvideorecord_help'] = 'If enabled, students and teachers can record videos directly using their device camera.';
$string['allowvideorecording'] = 'Allow video recording';
$string['allowvideorecording_help'] = 'When enabled site-wide, activity admins may allow students and teachers to record videos in the browser.';
$string['allowvideoupload'] = 'Allow video uploads';
$string['allowvideoupload_help'] = 'If enabled, students and teachers can upload video files directly to the system.';
$string['allowvideouploads'] = 'Allow video uploads';
$string['allowvideouploads_help'] = 'When enabled site-wide, activity admins may allow students and teachers to upload video files directly to the activity.';
$string['allowyoutube'] = 'Allow external video links';
$string['allowyoutube_help'] = 'If enabled, students and teachers can paste a link to an externally-hosted video for assessment. Supported platforms include YouTube, Vimeo, PeerTube instances (such as Tubes), Esup-Pod, Dailymotion, Opencast, Canal-U and Ubicast Nudgis, plus any platform whose share dialog gives an embed link. No per-server configuration is needed — pasting the link is enough.';
$string['allparticipants'] = 'All participants';
$string['allscores'] = '</span><span class="red">Self,</span> <span class="blue">Peer,</span> <span class="green">Teacher,</span> <span class="orange"> and Class</span> Scores';
$string['assess'] = 'Assess';
$string['assess_help'] = 'In the assess stage, students do self-assessment, peer assessment with the rubrics set up in Advanced Grading.  It is also possible to give a student the right to design a rubric by giving one of them \'teacher-rights\' or by designing a rubric on paper for the teacher to input. By default, students cannot see the teacher\'s scoring until after completing self assessment. Then students can view the teacher\'s assessment.';
$string['assessagain'] = 'Assess again';
$string['assessedby'] = 'Assessed by';
$string['assessorsandweightings'] = 'Assessors and weightings';
$string['assignclass'] = 'Assign class';
$string['assignclass_help'] = 'This feature allows a teacher to turn on or turn off the "Class" mode of assessment. The "Class" mode is for all the students watching a live, real-time performance to assess the speaker without a recording. This is more difficult to assess accurately, due to the time pressure, but it gives students practice in using and understanding the rubric, and keeps them learning actively instead of half-listening to a presentation. Students must log into the class website and find the appropriate Video Assessment activity on their course. They search for the student doing the performance and begin choosing the scores on each scale. The scores of all students are averaged for one single "Class" score for the whole class, thus mitigating too high or too low scores.';
$string['assignmentisdue'] = 'videoassessment is due';
$string['assignpeerassessors'] = 'Assign Peer Assessors';
$string['assignpeerassessorsrandomly'] = 'Assign peer assessors randomly';
$string['assignpeers'] = 'Assign peers';
$string['assignpeers_help'] = 'Enter the number of peer assessors.  Two peers is the default. There are three methods to assign peer assessors: 1) randomly from enrollees with only \'student\' role in the course, 2) randomly from members in a course group, and 3) manually. Both ways of random assignments can be adjusted manually after being auto-assigned.';
$string['assignpeersaftersave'] = 'Save this activity first, then you can assign peers.';
$string['assignpeersrandomly'] = 'Assign peers randomly';
$string['associate'] = 'Associate';
$string['associate_help'] = 'After uploading files, each video file must be associated to the correct performing student. The file is matched by selecting one student by their moodle login name (user) in the course. This is called the "associate" phase in the process (after "upload" and before "assess"). In this screen, a drop-down menu lists all the students (users) in the course (or in the section of the course).';
$string['associated'] = 'Associated';
$string['associations'] = 'Associations';
$string['autodeletefiles'] = 'Automatic file deletion at course end date';
$string['autodeletefiles_help'] = 'If enabled, all video files associated with this activity will be automatically deleted when the course end date is reached. This helps manage storage space after courses are completed.';
$string['availabledate'] = 'Available from';
$string['average'] = 'Average';
$string['awsaccesskeyid'] = 'Access key ID';
$string['awsaccesskeyid_desc'] = 'Key of an IAM user with only these permissions: bedrock:InvokeModel on the model below; transcribe:StartTranscriptionJob, GetTranscriptionJob and DeleteTranscriptionJob; s3:PutObject, GetObject and DeleteObject on videoassessment-aifeedback/* in the bucket below. AWS keys do not expire, so also deny the key outside the Moodle server\'s address (aws:SourceIp, exempting aws:ViaAWSService so that Transcribe can use the bucket).';
$string['awsbedrockmodel'] = 'Bedrock model';
$string['awsbedrockmodel_desc'] = 'Model ID or inference profile ID. A "jp." profile keeps requests in the Tokyo and Osaka regions; "global." profiles may use any region. Examples: jp.anthropic.claude-haiku-5-5 (fast), jp.anthropic.claude-sonnet-4-6. When you change it, allow the new model in the IAM policy too (for a profile, the profile and its model in every region it uses), or Bedrock refuses the request.';
$string['awsregion'] = 'Region';
$string['awsregion_desc'] = 'Region of Bedrock, Transcribe and the bucket, e.g. ap-northeast-1 (Tokyo).';
$string['awss3bucket'] = 'S3 bucket for Amazon Transcribe';
$string['awss3bucket_desc'] = 'An existing bucket in the region above, without dots in its name. Only needed for Amazon Transcribe. A lifecycle rule deleting videoassessment-aifeedback/ after one day is a good safety net.';
$string['awssecretaccesskey'] = 'Secret access key';
$string['awssecretaccesskey_desc'] = 'Shown by AWS only once, when the access key is created.';
$string['awssettings'] = 'Amazon Web Services';
$string['awssettings_desc'] = 'Used when Amazon Bedrock or Amazon Transcribe is chosen above. Bedrock does not store prompts or use them for training. Amazon Transcribe may use audio to improve AWS services unless your AWS organisation applies an AI services opt-out policy for Transcribe; apply one before using real students\' recordings.';
$string['backupdefaults'] = 'Backup defaults';
$string['backupusers'] = 'Include user data';
$string['backupusersdesc'] = 'Sets the default for whether to include user data (videos and grades) in backups.';
$string['before'] = 'Before';
$string['beforeafter'] = 'Before/after';
$string['beforeclass'] = 'Class';
$string['beforeduedate'] = 'before due date';
$string['beforegrade'] = 'Before grade';
$string['beforelabel'] = 'Before';
$string['beforemarks'] = 'Before scores';
$string['beforepeer'] = 'Peer';
$string['beforeself'] = 'Self';
$string['beforeteacher'] = 'Teacher';
$string['beforetraining'] = 'Training Pre-test';
$string['beforevideo'] = 'Before video';
$string['bonuspercentage'] = 'Bonus Percentage';
$string['bonuspercentage_help'] = 'The percentage of the final grade that will be allocated as a fairness bonus. This bonus is added on top of the total score. For example, if set to 10%, students can earn up to 10% additional points based on how fairly they score compared to the teacher\'s assessment.';
$string['bulkstatus_complete'] = 'Complete';
$string['bulkstatus_converting'] = 'Converting';
$string['bulkstatus_error'] = 'Error';
$string['bulkstatus_queued'] = 'Queued';
$string['bulkstatus_uploading'] = 'Uploading';
$string['bulkvideoupload'] = 'Bulk video upload';
$string['calendardue'] = '{$a} is due';
$string['calendargradingdue'] = '{$a} is due to be graded';
$string['changetraingingwarning'] = 'changetraingingwarning';
$string['changeuploadtype'] = 'changeuploadtype';
$string['class'] = 'Class';
$string['classassessments'] = 'Class Assessments';
$string['classgrading'] = 'Whole Class Grading';
$string['classgrading_help'] = 'If you want the whole class of students to watch a live performance and assess it in real time, use this feature. To turn on whole class grading, click \'Open Class Grading\'.  The default is "Close class grading".  All the student\'s grades will be totaled into one average grade.';
$string['clickonthe'] = 'Click on the';
$string['close'] = 'Close Class Grading';
$string['command_validator_disallowed_character'] = 'The command contains a character that is not allowed. Only letters, digits, spaces and the characters _ - . / = { } \' are permitted.';
$string['command_validator_empty'] = 'The command must not be empty.';
$string['command_validator_forbidden_substring'] = 'The command contains a forbidden sequence: {$a}. Shell metacharacters are not permitted.';
$string['command_validator_input_placeholder'] = 'The command must contain the {INPUT} placeholder exactly once.';
$string['command_validator_must_invoke_ffmpeg'] = 'The command must invoke the ffmpeg binary as its first token.';
$string['command_validator_must_invoke_mp4box'] = 'The command must invoke the MP4Box binary as its first token.';
$string['command_validator_output_placeholder'] = 'The command must contain the {OUTPUT} placeholder exactly once.';
$string['comment'] = 'Comment';
$string['confirmdeletegrade'] = 'Are you sure you want to delete this grade?';
$string['confirmdeletevideos'] = 'Are you sure you want to delete {$a} videos?';
$string['course'] = 'course';
$string['coursemisconf'] = 'Course setting is incorrect.';
$string['courseshortnameexist'] = 'Short name is already used for another course';
$string['createorselectrubric'] = 'Create or select rubric';
$string['currentgrade'] = 'Current grade in gradebook';
$string['daysbefore'] = 'days before';
$string['defaultcriterionbodylanguage'] = 'Good body language, facial expression, eye contact';
$string['defaultcriterioncontent'] = 'Interesting, engaging content';
$string['defaultcriterionlanguage'] = 'Easy-to-understand language';
$string['defaultcriterionstructure'] = 'Strong introduction, transitions, conclusions';
$string['defaultcriterionvoice'] = 'Clear voice with stress/intonation';
$string['defaultrubrictemplate'] = 'Quick-start rubric for general performances (modifiable)';
$string['defaultrubrictemplatedesc'] = 'This is a quick-start rubric template for general performances. You can customize it to fit your needs.';
$string['delayedteachergrade'] = 'Delayed Teacher Grade';
$string['delayedteachergrade_help'] = 'If enabled \'yes\', the teacher assessment ratings will not be shown to the student, until he/she has completed his/her self assessment. This will alleviate any bias in student scoring by not seeing a teacher score before they start assessing. If the Self weighting is 0%, there is no self-assessment to wait for: the student sees the teacher assessment straight away, and the total appears once the teacher has assessed. Peer assessors never see the teacher score or the total.';
$string['deleteselectedvideos'] = 'Delete selected videos';
$string['deletevideo'] = 'Delete video';
$string['deletevideos'] = 'Bulk Video Deletion';
$string['deletevideos_help'] = 'A teacher can delete multiple files this way.';
$string['deletevideos_videos'] = 'Videos';
$string['deletevideos_videos_help'] = 'All selected videos are deleted from the activity. Video data on the server will be cleaned up by Moodle cron.';
$string['description'] = 'Description';
$string['difference'] = 'difference';
$string['disassociate'] = 'Disassociate';
$string['diskspacetmpl'] = 'Server disk space: {$a->free} free / {$a->total} total';
$string['donotclickhere'] = 'Do not click here.';
$string['downloadexcel'] = 'Download results in Excel';
$string['dropvideofileshere'] = 'Drop video files here';
$string['duedate'] = 'Due date';
$string['duplicateerrors'] = 'Duplicate Errors';
$string['duplicatefor'] = 'Duplicate for';
$string['duplicaterubric'] = 'Duplicate Rubric';
$string['duplicaterubric_help'] = 'This feature will repeat the rubric that has been created for the teacher, and duplicate the rubric into the assessments of self, peer, and class modes.';
$string['duplicatesuccess'] = 'Duplicate Success';
$string['educatornote_landscape'] = 'Note to educators: for best results advise learners to always record videos with their smartphone in landscape position (horizontal).';
$string['embednottrusted'] = 'This external video is not shown inline because its host ({$a}) is not on the trusted external-video host list.';
$string['embednottrusted_addhost'] = 'A site administrator can allow this host under Site administration ▸ Plugins ▸ Activity modules ▸ Video Assessment ▸ Trusted external-video hosts.';
$string['embedopenexternal'] = 'Open the video in a new tab';
$string['errorcapturingmedia'] = 'Error capturing media:';
$string['errorcheckvideostodelete'] = 'Check videos to delete.';
$string['errorgraderange'] = 'Enter a number from 0-100.';
$string['errorinvalidtiming'] = 'Invalid timing value';
$string['errornovideorecord'] = 'Please add a video record first';
$string['errorovermaximumpossiblegrade'] = 'The grade to pass can not be greater than the maximum possible grade 100';
$string['erroruploadvideo'] = 'Please upload a video';
$string['event_grade_assigned'] = 'Grade assigned';
$string['event_peer_review_submitted'] = 'Peer review submitted';
$string['event_report_viewed'] = 'Report viewed';
$string['event_video_uploaded'] = 'Video uploaded';
$string['existingcourse'] = 'Publish to an existing course';
$string['existingcourse_help'] = 'If set to other than (New), videos will be published to the selected course. You need to be able to add resources to the course.';
$string['existingcourseornewcourse'] = 'Publish to an Existing Course<br /> or a New Course';
$string['externalvideo'] = 'External video';
$string['failed'] = 'Fail';
$string['failednotice'] = 'Sorry. Some of your scores were {$a->accepteddifference}% different from standard scores. You must have all "O", no "X".<br />{$a->button}';
$string['feedback'] = 'Feedback';
$string['feedbackfrom'] = 'Feedback from {$a}';
$string['ffmpegcommand'] = 'FFmpeg command';
$string['ffmpegcommanddesc'] = 'FFmpeg command line with placeholders: {INPUT} {OUTPUT}';
$string['ffmpegthumbnailcommand'] = 'FFmpeg thumbnail command';
$string['ffmpegthumbnailcommanddesc'] = 'FFmpeg command line with placeholders: {INPUT} {OUTPUT}, with options to output an image';
$string['filedeleted'] = 'File is deleted.';
$string['fileuploadlinks'] = 'File uploads / Links';
$string['fileuploads'] = 'File uploads';
$string['finalscore'] = 'Final    Score';
$string['finalscorefortable'] = 'Final score';
$string['finishmakingrubric'] = 'Finish making rubric → Go to assess';
$string['finishmakingrubricaction'] = 'Finish making rubric';
$string['firstassess'] = 'First assess';
$string['firstassessmentbystudent'] = 'First assessment by student';
$string['firstassessmentbyteacher'] = 'First assessment by teacher';
$string['fullnamecourse'] = 'Course Full Name';
$string['gdprcookiesuppression'] = 'Suppress tracking cookies (GDPR)';
$string['gdprcookiesuppression_help'] = 'When enabled, external videos are embedded through the privacy-enhanced host (youtube-nocookie.com for YouTube, the Do-Not-Track parameter for Vimeo) so the video service does not set tracking cookies until the learner starts playback. Recommended for GDPR compliance.';
$string['generalcomments'] = 'General Comments';
$string['grade'] = 'Grade';
$string['grade_grading_name'] = 'Grading';
$string['grade_help'] = 'This section is for settings that combine the self/peer/class/teacher grades. One combined grade will be uploaded to the Gradebook in this class. Scoring details can be analyzed and downloaded in Excel format by going to the main assessment page and finding the download link. In addition, the Advanced options section has optional settings for pre-calibration and fairness bonus to improve self assessment.';
$string['grade_rating_name'] = 'Rating';
$string['gradecategory'] = 'Grade Category';
$string['graded'] = 'Graded';
$string['gradeitem:beforeclass'] = 'Class';
$string['gradeitem:beforepeer'] = 'Peer';
$string['gradeitem:beforeself'] = 'Self';
$string['gradeitem:beforeteacher'] = 'Teacher';
$string['gradeitem:beforetraining'] = 'Training Pre-test';
$string['gradingareadefined'] = 'Can not duplicated because rubric is already exist';
$string['gradingmethod_help'] = 'Choose the advanced grading method that should be used for calculating grades in the given context.

To disable advanced grading and switch back to the default grading mechanism, choose \'Simple direct grading\'.';
$string['group'] = 'group';
$string['groupname'] = 'Group name';
$string['inputnewcoursename'] = 'Input a new course name';
$string['inputnewcourseshortname'] = 'Input a new course short name';
$string['insertintosection'] = 'Insert into Section';
$string['installerrorffmpegdoesnotexist'] = 'The default installation path of ffmpeg does not exist!';
$string['installerrorffmpegversionnotfound'] = 'The ffmpeg version number was not found. Please check if ffmpeg is installed and working correctly on the system.';
$string['installsuccessffmpeg'] = 'ffmpeg detected successfully: {$a}';
$string['invalidid'] = 'Invalid ID';
$string['invaliduploadedfile'] = 'Uploaded file is invalid.';
$string['latesubmissionsaccepted'] = 'Allowed until {$a}';
$string['level'] = 'Level';
$string['liststudents'] = 'List students';
$string['loading'] = 'Loading...';
$string['managegrades'] = 'Manage grades';
$string['manageuploadedvideos'] = 'Manage uploaded videos';
$string['managevideo'] = 'Manage videos';
$string['managevideos'] = 'Manage videos';
$string['managevideos_help'] = 'The "Manage Videos" admin page has nine functions to click. You do not have to touch any function unless you wish to change the default settings.
<br />a. Upload a Video
<br />b. Bulk Upload Videos
<br />c. Bulk Video Deletion
<br />d. Associate
<br />e.  Assess
<br />f.  Assign Peers
<br />g. Publish Videos
<br />h. Assign Class
<br />i.  Duplicate Rubric';
$string['markasreadonnotificationno'] = 'Notifications are not marked as read automatically.';
$string['markasreadonnotificationyes'] = 'Notifications are marked as read automatically.';
$string['maximumpoints'] = 'maximum points';
$string['messageprovider:aifeedback'] = 'Transcript and AI feedback on a submitted video';
$string['mobilequickmail'] = 'Mobile Quickmail';
$string['modgrade'] = 'Grade Type';
$string['modgrade_help'] = 'For video assessment, do not change the default settings here for "Grade Type". The Grade Type is "Point" and the maximum grade is "100".  If you change the settings, the video assessment system may not work.';
$string['modulename'] = 'Video Assessment';
$string['modulenameplural'] = 'Video Assessments';
$string['mp4boxcommand'] = 'MP4Box command';
$string['mp4boxcommanddesc'] = 'MP4Box command which enables progressive playback of MP4 videos';
$string['myvideos'] = 'My video';
$string['namesort'] = 'First name / Surname';
$string['no'] = 'No';
$string['nomoresubmissionsaccepted'] = 'Only allowed for participants who have been granted an extension';
$string['nopeergroup'] = 'No peer groups yet';
$string['nostudentsingroup'] = 'No students found in this course.';
$string['notattempted'] = 'Not attempted';
$string['notext'] = 'No text';
$string['notgradedyet'] = 'Not graded yet.';
$string['notificationcarriergroup'] = 'Notification carrier';
$string['notificationcarriergroup_help'] = 'There are two choices for notifications: by the registered Moodle email address in the site, or by Mobile Quickmail (an optional block for using mobile phone email addresses). One or both can be selected.';
$string['notificationcontenttypegroup'] = 'Notification content';
$string['notificationmessagesent'] = 'Notification Message sent';
$string['notifications'] = 'Notifications';
$string['notifications_help'] = 'Notifications send the assessment information to the students via their email inboxes or their mobile quickmail addresses. There are four kinds of notifications:
<br />a. Teacher Comment notification
<br />b. Peer Comment notification
<br />c. Reminder notification
<br />d. Video upload/reupload notification';
$string['notificationssendtype'] = 'Notification carrier';
$string['notifystudent'] = 'Notify student';
$string['notsupportedbrowser'] = 'This browser is not supported';
$string['novideo'] = 'No video';
$string['numberofpeerassessors'] = 'Number of Peer Assessors';
$string['numberofpeers'] = 'Number of peers';
$string['offairnessbonus'] = 'of Fairness bonus';
$string['ofteacherscore'] = 'of teacher score = ';
$string['onduedate'] = 'on due date';
$string['onpeerassessment'] = 'on peer assessment';
$string['onselfassessment'] = 'on self assessment';
$string['onselfassessmentwithcomments'] = 'on self assessment with 20 words of comments';
$string['ontopoftotal'] = 'On top of total';
$string['onvideouploaded'] = 'on video uploaded';
$string['open'] = 'Open Class Grading';
$string['operations'] = 'Operations';
$string['or'] = 'or';
$string['order'] = 'Order';
$string['orderasc'] = 'Ascending';
$string['orderdesc'] = 'Descending';
$string['originalname'] = 'Original name';
$string['passed'] = 'Pass';
$string['passednotice'] = 'Congratulations! All of your scores were near standard scores!<br />Go to {$a} assessment.';
$string['path'] = 'Path';
$string['pause'] = 'Pause';
$string['peer'] = 'Peer';
$string['peerassessments'] = 'Peer assessments';
$string['peerassessors'] = 'Peer Assessors';
$string['peerassign_confirmcourse'] = 'This will reset all peer assignments and assign {$a} random peer(s) to each student. Continue?';
$string['peerassign_confirmgroup'] = 'This will reset peer assignments for all members in "{$a->group}" and assign {$a->count} random peer(s) from within the group. Continue?';
$string['peerassign_groupempty'] = 'The group has no members.';
$string['peerassign_groupnotfound'] = 'Group not found. Please try again.';
$string['peerassign_groupsize'] = 'The group has {$a->members} member(s), so each member can have at most {$a->max} peer(s).';
$string['peerassign_invalidgroup'] = 'Invalid group selected. Please try again.';
$string['peerassign_notenoughmembers'] = 'Not enough members in group "{$a->group}" to assign {$a->count} peer(s) to each member.';
$string['peerassign_notenoughstudents'] = 'Not enough students to assign {$a} peers each.';
$string['peerassignmentrequired'] = 'You must assign peer assessors when Peer % is greater than 0 or Number of Peer Assessments is greater than 0. Either assign peers or set both values to 0.';
$string['peercomentnotificationlabel'] = 'Peer Comment notification';
$string['peerfairnessbonus'] = 'Peer Fairness Bonus';
$string['peerfairnessbonus_help'] = 'The Peer Fairness bonus rewards students who score \'fairly\', that is, their scores are not all \'100s" or "0s" and fairly close to what the teacher is scoring. The options for setting up this tool include deciding how much of a bonus (% of final score) you will assign, and how much of that bonus students will receive based on proximity to the teachers score.';
$string['peerfairnessbonusfortable'] = '+PeerFairness<br>bonus';
$string['peergroup'] = 'Peer group';
$string['peerratings'] = 'Peer ratings';
$string['peers'] = 'Peers';
$string['peertnotificationtemplate'] = 'Dear [[student name]],
Good work! One of your classmates just checked your presentation
video and made some scores and comments. Here they are:
[[assignment name]] [[current date]]
Here is a link to this report: [[link to student page to view assessment]]
**your classmates will get a bonus if they score you fairly**
Send an email to me if you have a question [[teacher email address]]
Best regards,
[[teacher name]]';
$string['pleasechoosegradingareas'] = 'Please choose grading areas';
$string['pleasechoosevideos'] = 'Please choose videos';
$string['pleasedefinerubricforteacher'] = 'Please define rubric for teacher';
$string['pluginadministration'] = 'Video Assessment administration';
$string['pluginname'] = 'Video Assessment';
$string['preventlate'] = 'Prevent late submissions';
$string['preventvideouploads'] = 'Prevent video uploads';
$string['preventvideouploads_help'] = 'If enabled, students will not be able to upload videos for this activity.';
$string['previewvideo'] = 'Preview video';
$string['printreport'] = 'Print report';
$string['printrubrics'] = 'Print all rubric report';
$string['printview'] = 'Open print view';
$string['privacy:metadata:aitranscription'] = 'When the site uses an OpenAI-compatible transcription endpoint, learners\' recordings are sent to it to be turned into text.';
$string['privacy:metadata:aitranscription:audio'] = 'The audio recording.';
$string['privacy:metadata:aitranscription:language'] = 'The language spoken, if the teacher set it.';
$string['privacy:metadata:aws'] = 'When the site uses Amazon Web Services, recordings are sent to Amazon Transcribe (through the site\'s S3 bucket, deleted after transcription) and transcripts to Amazon Bedrock.';
$string['privacy:metadata:aws:audio'] = 'The audio recording (Amazon Transcribe).';
$string['privacy:metadata:aws:language'] = 'The language spoken, if the teacher set it (Amazon Transcribe).';
$string['privacy:metadata:aws:transcript'] = 'The transcript, the teacher\'s task description and target words (Amazon Bedrock).';
$string['privacy:metadata:core_ai'] = 'When the site uses Moodle AI providers, transcripts of learners\' recordings are sent to the site\'s AI provider through Moodle\'s AI subsystem, which records each request.';
$string['privacy:metadata:core_files'] = 'Learners\' recordings for AI speech feedback are stored as files.';
$string['privacy:metadata:core_message'] = 'Learners get the transcript of each submitted video, with the AI\'s comments, as a Moodle notification.';
$string['privacy:metadata:videoassessment'] = 'Information about the videoassessment files.';
$string['privacy:metadata:videoassessment:class'] = 'Number of class.';
$string['privacy:metadata:videoassessment:course'] = 'Course ID number.';
$string['privacy:metadata:videoassessment:intro'] = 'Details about the file.';
$string['privacy:metadata:videoassessment:name'] = 'Name of the course.';
$string['privacy:metadata:videoassessment:ratingpeer'] = 'Rating by peer.';
$string['privacy:metadata:videoassessment:ratingself'] = 'Rating by self.';
$string['privacy:metadata:videoassessment:ratingteacher'] = 'Rating by teacher.';
$string['privacy:metadata:videoassessment:timemodified'] = 'Last modification time.';
$string['privacy:metadata:videoassessment:trainingdesc'] = 'Description about the training.';
$string['privacy:metadata:videoassessment_aggregation'] = 'Information about the videoassessment aggregations.';
$string['privacy:metadata:videoassessment_aggregation:timemodified'] = 'Modification time.';
$string['privacy:metadata:videoassessment_aggregation:timing'] = 'videoassessment aggregation time.';
$string['privacy:metadata:videoassessment_aggregation:userid'] = 'The user for whom this videoassessment aggregation.';
$string['privacy:metadata:videoassessment_aggregation:videoassessment'] = 'videoassessment ID.';
$string['privacy:metadata:videoassessment_aifb_attempts'] = 'Spoken attempts sent for AI feedback.';
$string['privacy:metadata:videoassessment_aifb_attempts:feedback'] = 'The AI\'s comments on the attempt.';
$string['privacy:metadata:videoassessment_aifb_attempts:timecreated'] = 'When the attempt was recorded.';
$string['privacy:metadata:videoassessment_aifb_attempts:timeviewed'] = 'When the learner first read the feedback.';
$string['privacy:metadata:videoassessment_aifb_attempts:transcript'] = 'The text transcribed from the recording.';
$string['privacy:metadata:videoassessment_aifb_attempts:userid'] = 'The learner who made the attempt.';
$string['privacy:metadata:videoassessment_grade_items'] = 'List of grade Items.';
$string['privacy:metadata:videoassessment_grade_items:gradeduser'] = 'User who grading.';
$string['privacy:metadata:videoassessment_grade_items:type'] = 'Name or type of grade.';
$string['privacy:metadata:videoassessment_grade_items:videoassessment'] = 'videoassessment ID.';
$string['privacy:metadata:videoassessment_grades'] = 'Grading records about video.';
$string['privacy:metadata:videoassessment_grades:grade'] = 'Grade number.';
$string['privacy:metadata:videoassessment_grades:gradeitem'] = 'Grading ID.';
$string['privacy:metadata:videoassessment_grades:submissioncomment'] = 'Comment about grade.';
$string['privacy:metadata:videoassessment_grades:timemarked'] = 'Grading entry time.';
$string['privacy:metadata:videoassessment_grades:videoassessment'] = 'videoassessment ID.';
$string['privacy:metadata:videoassessment_peers'] = 'Peer partner information.';
$string['privacy:metadata:videoassessment_peers:peerid'] = 'Peer ID.';
$string['privacy:metadata:videoassessment_peers:userid'] = 'Peer partner user ID.';
$string['privacy:metadata:videoassessment_peers:videoassessment'] = 'videoassessment ID.';
$string['privacy:metadata:videoassessment_report_views'] = 'When each learner last opened their own assessment report.';
$string['privacy:metadata:videoassessment_report_views:timeviewed'] = 'The time the learner last opened their report.';
$string['privacy:metadata:videoassessment_report_views:userid'] = 'The learner who opened the report.';
$string['privacy:metadata:videoassessment_report_views:videoassessment'] = 'videoassessment ID.';
$string['privacy:metadata:videoassessment_sort_items'] = 'List of sort items.';
$string['privacy:metadata:videoassessment_sort_items:itemid'] = 'Sort item ID.';
$string['privacy:metadata:videoassessment_sort_items:type'] = 'Type of sort items.';
$string['privacy:metadata:videoassessment_sort_order'] = 'Sorting order of sort items.';
$string['privacy:metadata:videoassessment_sort_order:sortitemid'] = 'Id of sort item.';
$string['privacy:metadata:videoassessment_sort_order:userid'] = 'For whom this sortable item is.';
$string['privacy:metadata:videoassessment_video_assocs'] = 'Video assignments.';
$string['privacy:metadata:videoassessment_video_assocs:associationid'] = 'User who associate with this video.';
$string['privacy:metadata:videoassessment_video_assocs:timemodified'] = 'Last modification time.';
$string['privacy:metadata:videoassessment_video_assocs:videoassessment'] = 'videoassessment ID.';
$string['privacy:metadata:videoassessment_video_assocs:videoid'] = 'Video storage ID.';
$string['privacy:metadata:videoassessment_videos'] = 'Information about uploaded video.';
$string['privacy:metadata:videoassessment_videos:filename'] = 'Server name of the video file.';
$string['privacy:metadata:videoassessment_videos:filepath'] = 'Path of the video file.';
$string['privacy:metadata:videoassessment_videos:originalname'] = 'Uploaded name of the video file.';
$string['privacy:metadata:videoassessment_videos:timecreated'] = 'Uploaded time of the file.';
$string['privacy:metadata:videoassessment_videos:timemodified'] = 'Last modification time of the file.';
$string['privacy:metadata:videoassessment_videos:videoassessment'] = 'videoassessment ID.';
$string['processingrecording'] = 'Processing recording...';
$string['publishvideos'] = 'Publish Videos';
$string['publishvideos_help'] = 'In this stage, after all performances are assessed, a teacher can select videos for long term preservation. These videos will be published to a
separate, newly created course in your site.';
$string['publishvideos_videos'] = 'Videos';
$string['publishvideos_videos_help'] = 'Selected videos will be published to an existing course or a new course.';
$string['publishvideostocourse'] = 'Publish videos to a course';
$string['quickSetup'] = 'Quick Setup';
$string['quickSetup_help'] = 'Quick Setup';
$string['ratingclass'] = 'ratingclass';
$string['ratingclass_help'] = 'This rating is not used with video recordings, but for live performances, with all classmates making scores and giving comments. Usually at 0%, even if turned \'on\', the purpose of the whole class rating is to keep the audience busy and learning the rubrics. It must be turned on in the Grading menu. In reports, the class average score is usually shown in the color \'yellow\'.';
$string['ratingpeer'] = 'Peer weighting';
$string['ratingpeer_help'] = 'Set the weighting of the peer grading within a student\'s total grade. More than one peer can grade the student (default is 2), and the average score of the peers will be displayed. In reports, the peer\'s scores are usually shown in the color \'blue\'.';
$string['ratings'] = 'Ratings';
$string['ratings_help'] = 'When combining self/peer/class/teacher assessments, a teacher can set the weighting of each type of assessment within 100%. Typical weightings might be Teacher-80%, Self-10%, Peer-10%, Class-0%. The total of the percentages must be 100%, or a warning will appear. If you wish for the teacher to be the only assessor, then set the percentages like this: Teacher-100%, Self-0%, Peer-0%, Class-0%.';
$string['ratingself'] = 'Self weighting';
$string['ratingself_help'] = 'Set the weighting of the self grading within a student\'s total grade. Self assessment is often influenced by others" scores, so the teacher\'s score is not shown until a student has completed her/his self assessment. The self scores are usually shown in the color \'red\'. Set it to 0% to switch self-assessment off; students then get no self-assessment button.';
$string['ratingteacher'] = 'Teacher weighting';
$string['ratingteacher_help'] = 'Set the weighting of the teacher\'s grading of a student\'s total grade. More than one teacher can grade the student, and the average score of the teachers will be displayed. If the teacher is the only rater, then this setting should be 100%, and all others 0%. The teacher\'s scores are usually shown in the color \'green\'.';
$string['readyforuse'] = 'Ready for use';
$string['reallydeletevideo'] = 'Are you sure you want to delete this video?';
$string['reallyresetallpeers'] = 'This will reset peer assignments and re-assign randomly. Continue?';
$string['recordnewvideo'] = 'Record New Video (max. length 2 minutes)';
$string['recordnewvideo_help'] = 'Record a new video here and now, directly with this device\'s camera — no separate app or file is needed. When you choose this option the browser will ask for permission to use your camera and microphone; allow it, then use the record and stop controls that appear. Recordings are limited to two minutes, which keeps the file small and the upload fast. After you stop, the clip is uploaded and converted automatically. For the best result on a phone, hold it in landscape (horizontal) orientation.';
$string['recordradios'] = 'Record New Video';
$string['recordradios_help'] = 'Record New Video is for directly recording a video for assessment.
This function accesses the camera on your computer or mobile phone and starts a video recording.
In contrast, the "Upload Video File" selection goes to the photo/video library of files to allow you to select a previously recorded video to upload.
<br/>*Click the stop recording button, and then upload it automatically*';
$string['registeredemail'] = 'registered email';
$string['remark'] = 'Remark';
$string['reminder_notifition_mail_cron'] = 'reminder notifition mail cron';
$string['remindernotification'] = 'Reminder Notification';
$string['remindernotificationtemplate'] = 'Dear [[student name]],
Have you watched and checked your presentation?
Its due date is/was on June x. Here is a link:
[[link to self-assessment page]]
Be sure to write at least 3 comments as well as scores.
Send an email to your me if you have a question [[teacher email
address]]. Thanks!
Best regards,
[[teacher name]]';
$string['report'] = 'Report';
$string['reportnew'] = 'New Report Available';
$string['reportviewed'] = 'Report Viewed';
$string['resetsubmission'] = 'Delete video / link and assessments';
$string['resetsubmissionconfirm'] = 'Delete the video / link of {$a} together with every self, peer and teacher assessment of it? The learner goes back to "no video" and can upload a new one. This cannot be undone.';
$string['resetsubmissiondone'] = 'The video / link and all assessments of {$a} have been deleted. The learner can now upload a new video.';
$string['results'] = 'Results';
$string['resumerecording'] = 'Resume Recording';
$string['retakevideo'] = 'Retake a video';
$string['reuploadvideo'] = 'Replace the linked / uploaded video';
$string['rubricimport'] = 'Import rubric from Excel';
$string['rubricimportbutton'] = 'Import rubric';
$string['rubricimportcriterion'] = 'Criterion';
$string['rubricimported'] = 'The rubric has been imported (criteria: {$a}). It is used for the teacher, self, peer and class assessments.';
$string['rubricimportexamplecriterion1'] = 'Clear voice with stress and intonation';
$string['rubricimportexamplecriterion2'] = 'Easy-to-understand language';
$string['rubricimportexamplelevel1'] = 'Poor';
$string['rubricimportexamplelevel2'] = 'Fair';
$string['rubricimportexamplelevel3'] = 'Good';
$string['rubricimportexamplelevel4'] = 'Excellent';
$string['rubricimportfailed'] = 'The rubric was not imported. Correct the following and upload the file again:';
$string['rubricimportfile'] = 'Rubric file';
$string['rubricimportfile_help'] = 'An Excel workbook (.xlsx) or an OpenDocument spreadsheet (.ods) laid out like the template. Only the first sheet is read. An old .xls workbook must first be saved as .xlsx.';
$string['rubricimportintro'] = 'Make this activity\'s rubric in a spreadsheet and upload it here.

* Each row is one criterion. Write the criterion in column A, then each level in a pair of columns: the level description, then its points (B and C, D and E, and so on).
* A criterion needs at least two levels with different points. Criteria may have different numbers of levels.
* The first row holds the headings and is not imported.
* The rubric is used for the teacher, self, peer and class assessments.

When the activity already has a rubric, the template contains it, so you can change it and upload it again.';
$string['rubricimportinuse'] = 'Videos have already been assessed with this rubric, so an import cannot replace it. You can still change it in the rubric editor.';
$string['rubricimportlevel'] = 'Level {$a}';
$string['rubricimportpoints'] = 'Points';
$string['rubricimportreplaces'] = 'This activity already has a rubric. Importing replaces its criteria and levels for the teacher, self, peer and class assessments.';
$string['rubricimportrowerror'] = 'Row {$a->row}: {$a->error}';
$string['rubricimporttemplate'] = 'Download the template';
$string['rubricimporttemplatefile'] = '{$a} rubric';
$string['rubricimporttoolarge'] = 'The first sheet is too large to be a rubric. Write one criterion per row, as in the template.';
$string['rubricimportunreadable'] = 'The file could not be read as a spreadsheet. Upload an .xlsx or .ods file laid out like the template.';
$string['rubricnotcompleted'] = 'Please complete all rubric criteria before submitting.';
$string['save'] = 'Save';
$string['saveandcreaterubric'] = 'Save and create rubric';
$string['saveandreturntosettings'] = 'Save and return to settings';
$string['saveassociations'] = 'Save associations';
$string['score'] = 'Score';
$string['scores'] = 'Scores';
$string['seecomment'] = '[See comment]';
$string['seereport'] = 'See report';
$string['seevideo'] = '[See video]';
$string['selectvideoservice'] = 'Video service';
$string['self'] = 'Self';
$string['selfassessmentdisabled'] = 'Self-assessment is not used in this activity (Self weighting is 0%).';
$string['selfassessments'] = 'Self assessments';
$string['selffairnessbonus'] = 'Self Fairness Bonus';
$string['selffairnessbonus_help'] = 'The Self Fairness bonus rewards students who score \'fairly\', that is, their scores are not all \'100s" or "0s" and fairly close to what the teacher is scoring. The options for setting up this tool include deciding how much of a bonus (% of final score) you will assign, and how much of that bonus students will receive based on proximity to the teachers score.';
$string['selffairnessbonusfortable'] = '+SelfFairness<br>bonus';
$string['selfpeer'] = 'Self / Peer';
$string['selfratings'] = 'Self ratings';
$string['settotalratingtoahundredpercent'] = 'Four ratings (Teacher + Self + Peer + Class) must equal 100%.';
$string['shortnamecourse'] = 'Course Short Name';
$string['simpledirectgroup'] = 'Grading - simple direct';
$string['singlevideoupload'] = 'Single video upload';
$string['sortby'] = 'Sort by';
$string['sortid'] = 'Sort by ID';
$string['sortmanually'] = 'Sort manually';
$string['sortname'] = 'Sort by name';
$string['startrecoding'] = 'Start Recording';
$string['stateinfo'] = 'Videoassess state info';
$string['stoprecording'] = 'Stop Recording';
$string['studentrubric'] = 'Student rubric';
$string['studenttotal'] = 'Student total';
$string['submission'] = 'Submission';
$string['submissionby'] = 'Submission by {$a}';
$string['tabgrading'] = 'Grading';
$string['tabvideo'] = 'Video';
$string['takevideo'] = 'Take a video';
$string['task_automatic_file_deletion'] = 'Automatic file deletion at course end date';
$string['teacher'] = 'Teacher';
$string['teacherassesstraining'] = 'Assess training pre-test';
$string['teachercomentnotificationlabel'] = 'Teacher Comment notification';
$string['teachercommentnotification'] = 'Notification content';
$string['teachercommentnotification_help'] = 'a. Teacher Comment notification is to send an email to the student whenever a teacher makes comments and saves the assessment.
<br />b. Peer Comment notification: is to send an email notification to the student whenever a peer makes comments and saves the assessment.
<br />c. Reminder notification is given when a student has forgotten an assignment or is late.
<br />d. Video upload/reupload notification gives a notification to the teacher whenever a video is uploaded or re-uploaded into the video assessment module.
The email message format for each type of notification must be set up by the teacher.';
$string['teachernotificationtemplate'] = 'Dear [[student name]],
Good work! I just checked your presentation video and made some
scores and comments. Here they are:
[[assignment name]] [[current date]]
Here is a link to this report: [[link to student page to view assessment]]
You can redo your presentation on June 7th and get a better grade.
Send an email to me if you have a question [[teacher email address]]
Best regards,
[[teacher name]]';
$string['teacherratings'] = 'Teacher ratings';
$string['teacherrubric'] = 'Teacher rubric';
$string['teacherselfpeer'] = 'Teacher/self/peer/class';
$string['templatetextfornotification'] = 'Template text for notification';
$string['timemarked'] = 'Time marked';
$string['timing'] = 'Timing';
$string['timinggrade'] = '{$a} grade';
$string['timinglabel'] = 'Your word for before/after';
$string['timinglabel_help'] = 'By inputting a word here, you can customize the labels for "before" and "after." If this is left blank, standard "before" and "after" are used.';
$string['timingscores'] = '{$a} scores';
$string['title'] = 'Title:';
$string['total'] = 'Total';
$string['totalgrade'] = 'Total grade';
$string['totalscore'] = 'Total    Score';
$string['totalssheet'] = 'Totals';
$string['training'] = 'Training';
$string['trainingdesc'] = 'Training explanation';
$string['trainingdesc_help'] = 'Add an explanation to teach students how to score and what the accepted difference from teacher scores on each rubric criterion are. The students
need to receive all \'circles\' (within acceptable difference from teacher scores) to pass.';
$string['trainingdeschelp'] = 'Training explanation text';
$string['trainingdesctext'] = 'To pass this training, you (red score) must evaluate each scale within xx% of the teacher\'s score (green score). If you are xx% or under, you
receive a "maru" "O". If you are over xx%, you receive a "batsu" "X". All scales must be "O" before you can pass.';
$string['trainingpretest'] = 'Training Pre-test';
$string['trainingpretest_help'] = 'Similar to \'calibrating\' for scoring a test, this Training Pre-test function forces students to first pass a training test before moving on to actual scoring. Students watch an uploaded video and rubric provided by the teacher. They can only pass when they score within a decided difference (20% for example) from the pre-entered desired scores by the teacher.';
$string['trainingvideo'] = 'Training video';
$string['trainingvideo_help'] = 'Upload a video for the students to practice and complete scoring on the training Pre-test.';
$string['trustedembedhosts'] = 'Trusted external-video hosts';
$string['trustedembedhosts_help'] = 'External video links are turned into embedded players that teachers and peers load while grading. YouTube, Vimeo and Dailymotion always embed through their own player hosts and are safe. Self-hosted platforms (PeerTube, Esup-Pod, Opencast) and other platforms\' "embed" links instead use the host in the link the user pasted, so this list controls which of those hosts may be embedded — a safeguard against a learner pasting a phishing or clickjacking page. Enter one host per line; a host also covers its sub-domains (an entry of "univ.fr" trusts "media.univ.fr"). Lines starting with "#" are comments. Add your institution\'s own video-server hosts here. A link to a host that is not listed still works, but appears as a plain clickable link instead of an embedded player.';
$string['tryagain'] = 'Try again';
$string['typeofassessment'] = 'Types of assessment';
$string['unassociated'] = 'Unassociated';
$string['unlimited'] = 'Unlimited';
$string['upload'] = 'Upload video';
$string['uploadedat'] = 'Uploaded at';
$string['uploadedtime'] = 'Uploaded time';
$string['uploadfile'] = 'Upload Video File';
$string['uploadfile_help'] = 'Upload a video file already saved on your device — for example a clip recorded with your mobile phone camera or with a digital video camera, then transferred to this device. There are two stages: uploading the file, and then converting it. The converting process compresses the file to about 1/10th of its size and runs in the background, so you can leave the page while it finishes. If conversion is slow, your camera may be set to 4K, which is too high — lower the resolution and frame rate. VGA or 720p HD at 30fps works well.';
$string['uploadfilename'] = 'Filename';
$string['uploadfilesize'] = 'Size';
$string['uploadingvideo'] = 'Upload / link video';
$string['uploadingvideo_help'] = 'You can share your recorded performance for assessment with three methods. In this screen, students and teachers can:
<br />1) Paste a link to a video already hosted on a video platform (YouTube, Vimeo, a PeerTube or Esup-Pod instance, Dailymotion, Opencast, Canal-U, Ubicast Nudgis, and more). Portrait "Shorts"-style videos are supported.
<br />2) Upload a single video file from your device. Set your camera to its lowest resolution for a smaller file and a faster upload. Note: options 2 and 3 are only available to students if the default for "Students can upload videos" under "Video submissions" in the Settings menu is kept at "Yes", and the site admin has not disabled video uploads. Additionally, teachers can bulk upload video files from an SD card in "Bulk upload videos" under "Advanced options" in the Settings menu.
<br />3) Record a new video directly using your device camera and upload it here.';
$string['uploadingvideonotice'] = 'Uploading now, please wait a moment';
$string['uploadmessage'] = 'Your video file is over 500MB. Please retake the video at a lower resolution or re-upload a smaller file';
$string['uploadmimetype'] = 'Type';
$string['uploadprogress'] = 'Progress';
$string['uploadstatus'] = 'Status';
$string['uploadvideo'] = 'Upload / link a video';
$string['uploadvideo_help'] = 'Here a teacher can click a link and upload a single video file. The file should contain the performance of one student. Record the video of each performance separately. During video upload the file is compressed to 10% of the original size.';
$string['uploadvideos'] = 'Upload videos';
$string['uploadyoutube'] = 'Insert External Video Link';
$string['uploadyoutube_help'] = 'For better performance, upload your video to a video platform and paste its link here. Supported platforms:
<br />• YouTube (including Shorts) and Vimeo — paste the normal video link.
<br />• PeerTube instances such as Tubes (tubes.apps.education.fr) — paste the video link (the address containing /w/).
<br />• Esup-Pod instances — paste the video page link (the address containing /video/).
<br />• Dailymotion — paste the video link or a dai.ly short link.
<br />• Opencast, Canal-U, Ubicast Nudgis and other platforms — open the platform\'s "Share" or "Embed" dialog and paste the embed address it shows (an address containing /embed/ or ending in /iframe/).
<br />No server configuration is needed — pasting the link is enough. There is no thumbnail for linked videos on the assessment screen; just play the video and it will appear.';
$string['url'] = 'URL';
$string['url_error'] = 'Please enter a valid video link (YouTube, Vimeo, PeerTube, Esup-Pod, Dailymotion, or a platform embed link)';
$string['url_help'] = 'A link to a video hosted on YouTube, Vimeo, a PeerTube or Esup-Pod instance, Dailymotion, or the embed link from any other video platform\'s share dialog.';
$string['usedpeers'] = 'Number of Peer Assessors';
$string['usedpeers_help'] = 'Enter the number of peer assessors (0 or more). In Assign Peer Assessors below, the teacher can then assign the peer automatically or manually. The default is 2 peer assessors.';
$string['usedpeerserror'] = 'Number of Peer Assessors must be a non-negative integer (0 or greater).';
$string['video'] = 'Video';
$string['videoalreadyassociated'] = '{$a} has been already associated with a video.';
$string['videoassessment:addinstance'] = 'Add a new video assessment';
$string['videoassessment:associate'] = 'Associate bulk uploaded videos with users';
$string['videoassessment:bulkupload'] = 'Bulk upload videos';
$string['videoassessment:bulkupload_help'] = 'A teacher can drag multiple video files into this window. The files will upload and be converted in order. 10-20 files may take up to an hour depending on the resolution. Avoid high resolution videos such as 4K as the size is too large for efficient handling and is unnecessary for the purpose of performance assessment. VGA quality or 720HD 30fps is preferable. In testing, all video formats were compatible.';
$string['videoassessment:exportownsubmission'] = 'Export own submission';
$string['videoassessment:fetchcourses'] = 'Access course list for video publishing';
$string['videoassessment:fetchsections'] = 'Access course sections for video publishing';
$string['videoassessment:grade'] = 'Grade video assessment';
$string['videoassessment:gradepeer'] = 'Grade peer video assessment';
$string['videoassessment:managesorting'] = 'Manage student sorting order';
$string['videoassessment:submit'] = 'Submit video assessment';
$string['videoassessment:view'] = 'View video assessment';
$string['videoassessment:viewcomments'] = 'View assessment comments';
$string['videoassessmentname'] = 'Video assessment name';
$string['videoassessmentnotfound'] = 'Video assessment not found';
$string['videochangedduringassessment'] = 'The video was replaced or removed while you were assessing it, so your assessment was not saved. Please assess the current video.';
$string['videoconversionfailed'] = 'This video could not be converted, so it cannot be shown. Please upload it again. If this keeps happening, contact your site administrator.';
$string['videoconverting'] = 'Your uploaded video is being converted in the background. It will appear automatically once processing finishes — you do not need to upload it again.';
$string['videoembedtitle'] = '{$a->provider} video ({$a->host})';
$string['videoformat'] = 'Video format';
$string['videoformatdesc'] = 'Video format';
$string['videolocked'] = 'Your video can no longer be changed because it has already been assessed. If it must be replaced, please ask your teacher.';
$string['videolockedteacher'] = 'This learner\'s video has already been assessed, so it cannot be replaced directly. Use "Delete video / link and assessments" on the scores page first.';
$string['videonotfound'] = 'Video not found.';
$string['videonotificationtemplate'] = 'Dear [[teacher name]],
[[student name]] has just uploaded a video file.
To view it and assess it, please go to: [[link to self-assessment page]]
Best regards,
https://moodle.sgu.ac.jp';
$string['videopublishing'] = 'Video Publishing';
$string['videos'] = 'Videos';
$string['videoservice_dailymotion'] = 'Dailymotion';
$string['videoservice_esuppod'] = 'Esup-Pod';
$string['videoservice_opencast'] = 'Opencast';
$string['videoservice_other'] = 'Other (paste the embed link)';
$string['videoservice_peertube'] = 'PeerTube (e.g. Tubes)';
$string['videoservice_vimeo'] = 'Vimeo';
$string['videoservice_youtube'] = 'YouTube';
$string['videoservicehint'] = 'Paste a video link such as:';
$string['videostatusconversionfailed'] = 'Conversion failed. Please upload again.';
$string['videostatusconverting'] = 'Converting... It will appear here automatically.';
$string['videosubmissions'] = 'Video submissions';
$string['videouploadforthefirsttime'] = 'when the student uploads a video for first time';
$string['videouploadnotificationlabel'] = 'Video upload/reupload notification';
$string['viewassessmentsofmyvideo'] = 'View assessments of my video';
$string['viewassociatedvideos'] = 'View associated videos';
$string['viewresult'] = 'View result';
$string['weighting'] = 'Weighting';
$string['whatinfomationtosend'] = 'What information to send';
$string['whatinfomationtosendcontents'] = '<div class="max-with">[[student name]]<br/>[[VA assignment name]]<br/>[[current date]]<br/>[[link to view whole assessment report]]->view Report<br/>[[teacher email address]]<br/>[[teacher name]]</div>';
$string['whenevervideoupload'] = 'whenever a student re-uploads a video';
$string['whentosendnotification'] = 'When to send notification';
$string['within'] = 'within';
$string['xfeedback'] = '{$a} feedback';
$string['xunassignedstudents'] = '{$a} unassigned students';
$string['yes'] = 'Yes';
