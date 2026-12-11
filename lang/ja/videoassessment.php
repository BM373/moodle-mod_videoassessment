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
 * @copyright  2024 Don Hinkleman (hinkelman@mac.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['Reembedthelink'] = 'リンクを再埋め込み';
$string['accepteddifference'] = 'スコアの許容差';
$string['accepteddifference_help'] = 'スコアの許容差。デフォルト20%。ここでは、学生のスコアの許容範囲または「差」を、教師が事前に入力したスコアと比較して設定できます。学生のスコアがルーブリックの任意の基準で許容差外にある場合、トレーニング事前テストに不合格となり、再受験する必要があります。';
$string['additionalassessmentbyteacher'] = '教師による追加評価';
$string['addmember'] = 'メンバーを追加';
$string['addpeer'] = 'ピアを追加...';
$string['addpeergroup'] = 'ピアグループを追加';
$string['addprefixtolabel'] = 'ラベル名にプレフィックスを追加';
$string['addsuffixtolabel'] = 'ラベル名にサフィックスを追加';
$string['admin_settings_executable_locked'] = 'この実行可能ファイルパスはサイト管理者によりロックされており($CFG->preventexecpath = true)、本フォームから変更できません。';
$string['advancedgradingmethodsgroup'] = '評価方法';
$string['advancedgradingmethodsgroup_help'] = 'ビデオアセスメントでは、「評価方法」のデフォルト設定を変更しないでください。すべての設定でルーブリックを使用します。これはパフォーマンス評価の最良の方法だからです。設定を変更すると、ビデオアセスメントシステムが動作しなくなる可能性があります。';
$string['advancedoptions'] = '詳細オプション';
$string['after'] = '後';
$string['afterduedateevery'] = '締切日後、毎';
$string['aftergrade'] = '後評価';
$string['afterlabel'] = '後';
$string['aftermarks'] = '後スコア';
$string['afterpeer'] = '後 - ピア';
$string['afterself'] = '後 - 自己';
$string['afterteacher'] = '後 - 教師';
$string['aftervideo'] = '後ビデオ';
$string['aifb_attempt'] = '{$a} 回目';
$string['aifb_attempts'] = 'あなたの録音';
$string['aifb_attemptscount'] = '回答数';
$string['aifb_back'] = '学習者一覧に戻る';
$string['aifb_backtoactivity'] = '活動に戻る';
$string['aifb_count_analysing'] = '{$a->total}（うち、{$a->analysing} 件は AI による分析中）';
$string['aifb_count_consent'] = '提出動画 {$a} 件は AI 利用への同意待ち';
$string['aifb_disclaimer'] = 'このフィードバックは自動の文字起こしをもとに AI が書いたもので、誤りを含むことがあります。成績は教員の評価で決まります。';
$string['aifb_donecount'] = 'フィードバック済み';
$string['aifb_email_intro'] = '「{$a->activity}」（{$a->course}）に提出した動画の音声を文字に起こしました。聞き取った内容は次のとおりです。';
$string['aifb_email_link'] = 'AI が取り上げた箇所は、AI フィードバックのページで文字起こしに印を付けて表示しています。';
$string['aifb_email_nofeedback'] = '今回は AI がコメントを作成できませんでした。AI フィードバックのページで分析をやり直せます。';
$string['aifb_email_quote'] = '「{$a}」';
$string['aifb_email_subject'] = '動画の文字起こし: {$a}';
$string['aifb_error_analyse'] = 'AI が録音にコメントできませんでした。しばらくしてからやり直してください。';
$string['aifb_error_badresponse'] = 'AI の回答を読み取れませんでした。やり直してください。';
$string['aifb_error_emptytranscript'] = '録音から音声を聞き取れませんでした。マイクを確認してやり直してください。';
$string['aifb_error_format'] = 'この種類のファイルは使えません。次のいずれかをアップロードしてください: {$a}';
$string['aifb_error_noaudio'] = '提出された動画から音声を取り出せませんでした。';
$string['aifb_error_noaws'] = 'プラグインの設定に、AWS のアクセスキー、シークレットキー、リージョンのいずれかがありません。';
$string['aifb_error_nofile'] = '録音を受け取れませんでした。やり直してください。';
$string['aifb_error_notranscriber'] = 'このサイトでは文字起こしが設定されていません。';
$string['aifb_error_toolarge'] = '録音が大きすぎます（最大 25 MB）。短くしてください。';
$string['aifb_error_transcribe'] = '録音を文字に起こせませんでした。しばらくしてからやり直してください。';
$string['aifb_firstattempt'] = '最初の録音';
$string['aifb_fromvideo'] = '提出動画から';
$string['aifb_improvements'] = '改善点';
$string['aifb_intro'] = 'ここでは、あなたの話し方への AI のフィードバックを読めます。この活動で動画を提出すると、その音声が文字に起こされ、AI が良かった点と改善点に印を付けます。文字起こしはメールでも届きます。練習するときは、自分の声を録音する（音声のみ）か、音声ファイルをアップロードしてください。何度でもやり直せます。';
$string['aifb_keywords'] = '目標とする語句';
$string['aifb_lastattempt'] = '最後の録音';
$string['aifb_learner'] = '学習者';
$string['aifb_maxlength'] = '録音は {$a} 分で自動的に止まります。';
$string['aifb_nextstep'] = '次に意識すること:';
$string['aifb_noattempts'] = 'まだ録音はありません。';
$string['aifb_nomic'] = 'このブラウザではここで録音できません（マイクがないか、使用が許可されていません）。代わりに音声ファイルをアップロードできます。';
$string['aifb_notenabled'] = 'この活動では AI スピーチフィードバックが有効になっていません。';
$string['aifb_notfound'] = '（文字起こしの中に印を付けられませんでした）';
$string['aifb_notused'] = '未使用';
$string['aifb_open'] = 'AI スピーチフィードバックで練習する';
$string['aifb_openteacher'] = 'AI スピーチフィードバック: 学習者の録音';
$string['aifb_overview'] = '学習者の録音';
$string['aifb_policyintro'] = '最初の録音の前に、サイトの AI 利用ポリシーを読んで同意してください。';
$string['aifb_policyvideonote'] = '同意すると、提出した動画についても AI のフィードバックを作成し、文字起こしと AI のコメントをメールでお送りします。送るのは音声だけです。';
$string['aifb_record'] = '録音を始める';
$string['aifb_recordagain'] = '録音し直す';
$string['aifb_retry'] = '分析をやり直す';
$string['aifb_send'] = '送信してフィードバックを受ける';
$string['aifb_sending'] = '録音を送信しています...';
$string['aifb_showfeedback'] = 'フィードバックを表示';
$string['aifb_sitenotready'] = 'このサイトでは AI スピーチフィードバックがまだ設定されていません。サイト管理者が、フィードバックを書く AI と文字起こしサービスを選んで設定する必要があります（サイト管理 > プラグイン > 活動モジュール > Video assessment）。「Moodle の AI プロバイダ」を選ぶ場合は、「テキスト生成」アクションを持つ AI プロバイダも有効にしてください（サイト管理 > 一般 > AI）。';
$string['aifb_sitenotready_learner'] = 'AI スピーチフィードバックはまだ使えません。教員に問い合わせてください。';
$string['aifb_status_done'] = 'フィードバック完了';
$string['aifb_status_failed'] = '失敗';
$string['aifb_status_processing'] = '分析中';
$string['aifb_status_queued'] = '待機中';
$string['aifb_stillrunning'] = '録音を文字に起こしているところです。';
$string['aifb_stop'] = '停止';
$string['aifb_strengths'] = '良かった点';
$string['aifb_submitted'] = '録音を受け取りました。分析しています。';
$string['aifb_suggestion'] = '言い換え例:';
$string['aifb_summary'] = '全体のコメント';
$string['aifb_targetwords'] = '次の語句を使ってみましょう';
$string['aifb_task'] = '課題';
$string['aifb_transcript'] = '話した内容';
$string['aifb_tryityourself'] = '自分で試す';
$string['aifb_upload'] = 'または音声ファイルをアップロード';
$string['aifb_uploadsend'] = 'アップロードしてフィードバックを受ける';
$string['aifb_used'] = '使用';
$string['aifb_viewattempts'] = '表示';
$string['aifb_viewedcount'] = 'フィードバック閲覧';
$string['aifb_working'] = '録音を文字に起こして分析しています。通常 1 分以内に終わり、ページは自動で更新されます。';
$string['aifbteacherconsent'] = '教員のアップロードは同意済みと見なす';
$string['aifbteacherconsent_desc'] = '教員が学習者の代わりに動画を提出したとき、学習者が AI 利用ポリシーに同意していなくても、音声を AI に送ります。練習ページを使うには、学習者本人の同意が引き続き必要です。所属機関のデータ方針に合うか確認してください。';
$string['aifeedback'] = 'AI スピーチフィードバック';
$string['aifeedbackauto'] = '提出された動画も自動で AI にかける';
$string['aifeedbackauto_help'] = '動画ファイルが提出されると、次の cron 実行時に、動画の変換を待たずに音声を取り出して AI に送ります。学習者には文字起こしと AI のコメントがメールで届き（Moodle の通知として送るため、学習者の通知の設定が適用されます）、AI フィードバックのページにも表示されます。送るのは音声だけです。AI 利用ポリシーに同意していない学習者は、同意した時点で処理します（サイト設定で教員のアップロードを同意済みと見なす場合を除く）。外部の動画リンクは対象外です。提出のたびに文字起こしと AI の費用がかかります。オフにすると、AI フィードバックは練習ページでだけ使えます。';
$string['aifeedbackenable'] = '学習者のスピーチに AI がフィードバックする';
$string['aifeedbackenable_help'] = '学習者が動画を提出すると、その音声を文字に起こし、サイトの AI が下の課題と目標語に照らして、良かった点と改善点に印を付けます。学習者には文字起こしと AI のコメントがメールで届きます（通常、アップロードから 1 分以内）。AI フィードバックのページでは、その箇所に印の付いた文字起こしを読めます。送るのは音声だけで、映像は送りません。同じページで、学習者は自分の声を録音して何度でも練習できます。このフィードバックは評点を変えません。';
$string['aifeedbackengine'] = 'フィードバックを書く AI';
$string['aifeedbackengine_bedrock'] = 'Amazon Bedrock（下の AWS 設定）';
$string['aifeedbackengine_coreai'] = 'Moodle の AI プロバイダ（サイト管理 > 一般 > AI）';
$string['aifeedbackengine_desc'] = '「Moodle の AI プロバイダ」は、「テキスト生成」アクションを有効にしたプロバイダを使い、リクエストはそこに記録されます。「Amazon Bedrock」は、下の AWS キーで下に指定したモデルを直接呼び出します。Moodle 4.5 には Bedrock のプロバイダがないためです。';
$string['aifeedbackinstructions'] = 'AI に伝える課題と評価の観点';
$string['aifeedbackinstructions_help'] = '課題と、良いスピーチの条件を書きます。例: 「2 分間の自己紹介。導入、3 つのポイント、結論で構成する。過去形の動詞を確認する。」AI はこれに照らして文字起こしを評価し、学習者には録音欄の上に表示されます。';
$string['aifeedbackkeywords'] = '目標とする語句';
$string['aifeedbackkeywords_help'] = '学習者に使ってほしい語句を 1 行に 1 つ、またはカンマ区切りで入力します（例: firstly, in addition, in conclusion）。使ったかどうかは AI ではなくこのモジュールが正確に判定し、チェックリストで表示します。';
$string['aifeedbacklang'] = 'フィードバックの言語';
$string['aifeedbacklang_help'] = 'AI がコメントを書く言語です。既定では、各学習者の Moodle の言語で返します。';
$string['aifeedbacklang_learner'] = '各学習者の言語';
$string['aifeedbacksettings'] = 'AI スピーチフィードバック';
$string['aifeedbacksettings_desc'] = '学習者の録音を文字起こしサービスで文字にし、その文章に AI がコメントします。送るのは音声だけで、動画は送りません。各サービスの規約が所属機関のデータポリシーに合うか確認してください。';
$string['aitranscribeapikey'] = '文字起こし API キー';
$string['aitranscribeapikey_desc'] = '文字起こしのエンドポイントに送るキーです。空欄の場合は OpenAI AI プロバイダのキーを使います。そのキーはエンドポイントが api.openai.com のときだけ使われます。';
$string['aitranscribeendpoint'] = '文字起こしのエンドポイント';
$string['aitranscribeendpoint_desc'] = 'OpenAI 互換の音声認識エンドポイント（POST /audio/transcriptions）です。OpenAI のもの、ゲートウェイ、所属機関で動かす Whisper サーバのいずれも使えます。';
$string['aitranscribelang'] = '話す言語';
$string['aitranscribelang_auto'] = '自動で判定する';
$string['aitranscribelang_help'] = '学習者が録音で話す言語です。指定すると、特に短い録音で文字起こしが正確になります。';
$string['aitranscribemodel'] = '文字起こしのモデル';
$string['aitranscribemodel_desc'] = 'エンドポイントに送るモデル名です。例: whisper-1、gpt-4o-transcribe';
$string['aitranscribeservice'] = '文字起こしサービス';
$string['aitranscribeservice_aws'] = 'Amazon Transcribe（下の AWS 設定）';
$string['aitranscribeservice_desc'] = 'Amazon Transcribe には S3 バケットが必要です。録音をそこへアップロードして文字に起こし、文字を読み取った時点で録音・文字起こしのファイル・ジョブを削除します。';
$string['aitranscribeservice_openai'] = 'OpenAI 互換のエンドポイント';
$string['allowexternallinks'] = '外部動画リンクを許可';
$string['allowexternallinks_help'] = 'サイト全体で有効にすると、各活動の管理者は学生・教師に対して外部にホストされた動画の URL 貼り付けを許可できます。対応プラットフォーム: YouTube、Vimeo、PeerTube系(Tubes 等)、Esup-Pod、Dailymotion、Opencast、Canal-U、Ubicast Nudgis、その他共有ダイアログで埋め込みリンクを提供するプラットフォーム。';
$string['allowstudentpeerselection'] = '学生がピアを選択できるようにする';
$string['allowstudentpeerselection_help'] = '有効にすると、学生は自分でピアパートナーを選択できます。';
$string['allowstudentupload'] = '学生がビデオをアップロードできる';
$string['allowstudentupload_help'] = '有効にすると、学生はビデオを1つずつアップロードできます。一括アップロードは教師のみ利用可能です。';
$string['allowvideorecord'] = '動画の録画を許可';
$string['allowvideorecord_help'] = '有効にすると、学生と教師はデバイスのカメラで動画を直接録画できます。';
$string['allowvideorecording'] = '動画の録画を許可';
$string['allowvideorecording_help'] = 'サイト全体で有効にすると、各活動の管理者は学生・教師にブラウザでの直接録画機能を許可できます。';
$string['allowvideoupload'] = '動画のアップロードを許可';
$string['allowvideoupload_help'] = '有効にすると、学生と教師は動画ファイルをシステムに直接アップロードできます。';
$string['allowvideouploads'] = '動画ファイルのアップロードを許可';
$string['allowvideouploads_help'] = 'サイト全体で有効にすると、各活動の管理者は学生・教師に動画ファイルの直接アップロードを許可できます。';
$string['allowyoutube'] = '外部動画リンクを許可';
$string['allowyoutube_help'] = '有効にすると、学生と教師は外部にホストされた動画の URL を貼り付けて評価対象にできます。対応プラットフォーム: YouTube、Vimeo、PeerTube系(Tubes 等)、Esup-Pod、Dailymotion、Opencast、Canal-U、Ubicast Nudgis、その他共有ダイアログで埋め込みリンクを提供するプラットフォーム。サーバ側の個別設定は不要で、リンクを貼るだけで利用できます。';
$string['allparticipants'] = 'すべての参加者';
$string['allscores'] = '</span><span class="red">自己、</span> <span class="blue">ピア、</span> <span class="green">教師、</span> <span class="orange">クラス</span>スコア';
$string['assess'] = '評価';
$string['assess_help'] = '評価段階では、学生は高度な評価で設定されたルーブリックを使用して自己評価、ピア評価を行います。学生に「教師権限」を与えるか、教師が入力するためのルーブリックを紙で設計することで、学生にルーブリックを設計する権利を与えることも可能です。デフォルトでは、学生は自己評価を完了するまで教師の採点を見ることができません。その後、学生は教師の評価を閲覧できます。';
$string['assessagain'] = '【再評価】';
$string['assessedby'] = '評価者';
$string['assessorsandweightings'] = '評価者と重み付け';
$string['assignclass'] = 'クラスを割り当て';
$string['assignclass_help'] = 'この機能により、教師は評価の「クラス」モードをオンまたはオフにできます。「クラス」モードは、すべての学生がライブのリアルタイムパフォーマンスを視聴して、録画なしで話者を評価するためのものです。時間的プレッシャーのため正確に評価するのは困難ですが、学生にルーブリックの使用と理解の練習を提供し、プレゼンテーションを半分聞くのではなく、積極的に学習し続けさせます。学生はクラスウェブサイトにログインし、コースで適切なビデオアセスメントアクティビティを見つける必要があります。パフォーマンスを行っている学生を検索し、各スケールでスコアを選択し始めます。すべての学生のスコアは、クラス全体の単一の「クラス」スコアのために平均化され、高すぎるまたは低すぎるスコアを軽減します。';
$string['assignmentisdue'] = 'ビデオアセスメントの締切';
$string['assignpeerassessors'] = 'ピア評価者を割り当て';
$string['assignpeerassessorsrandomly'] = 'ピア評価者をランダムに割り当て';
$string['assignpeers'] = 'ピアを割り当て';
$string['assignpeers_help'] = 'ピア評価のために0〜3人のピアを割り当てることができます。デフォルトは1人のピアです。ピアを割り当てる方法は3つあります：1）コース全体でランダム、2）グループ内でランダム、3）手動。ランダム割り当ての両方の方法は、自動割り当て後に手動で調整できます。';
$string['assignpeersaftersave'] = 'ピアを割り当てるには、先にこの活動を保存してください。';
$string['assignpeersrandomly'] = 'ピアをランダムに割り当て';
$string['associate'] = '関連付け';
$string['associate_help'] = 'ファイルをアップロードした後、各ビデオファイルは正しいパフォーマンス学生に関連付ける必要があります。ファイルは、コース内の学生のMoodleログイン名（ユーザー）を選択することでマッチングされます。これはプロセスの「関連付け」段階と呼ばれます（「アップロード」の後、「評価」の前）。この画面では、ドロップダウンメニューにコース（またはコースのセクション）内のすべての学生（ユーザー）がリストされます。';
$string['associated'] = '関連付け済み';
$string['associations'] = '関連付け';
$string['autodeletefiles'] = 'コース終了日にファイルを自動削除';
$string['autodeletefiles_help'] = '有効にすると、この活動に関連するすべての動画ファイルは、コース終了日になると自動的に削除されます。コース終了後のストレージ容量の管理に役立ちます。';
$string['availabledate'] = '利用可能日';
$string['average'] = '平均';
$string['awsaccesskeyid'] = 'アクセスキー ID';
$string['awsaccesskeyid_desc'] = '次の権限だけを持つ IAM ユーザーのキーを使ってください。下のモデルへの bedrock:InvokeModel、transcribe:StartTranscriptionJob・GetTranscriptionJob・DeleteTranscriptionJob、下のバケットの videoassessment-aifeedback/* への s3:PutObject・GetObject・DeleteObject。AWS のキーには期限がないため、Moodle サーバのアドレス以外からは使えないようにもしてください（aws:SourceIp で拒否し、Transcribe がバケットを使えるよう aws:ViaAWSService は除外する）。';
$string['awsbedrockmodel'] = 'Bedrock のモデル';
$string['awsbedrockmodel_desc'] = 'モデル ID か推論プロファイル ID です。「jp.」のプロファイルなら、リクエストは東京・大阪のリージョンで処理されます。「global.」は全リージョンを使います。例: jp.anthropic.claude-haiku-5-5（速い）、jp.anthropic.claude-sonnet-4-6。変えたときは、IAM のポリシーでも新しいモデルを許可してください（プロファイルなら、プロファイルと、それが使う各リージョンのモデル）。許可しないと Bedrock が拒否します。';
$string['awsregion'] = 'リージョン';
$string['awsregion_desc'] = 'Bedrock・Transcribe・バケットのリージョンです。例: ap-northeast-1（東京）。';
$string['awss3bucket'] = 'Amazon Transcribe 用の S3 バケット';
$string['awss3bucket_desc'] = '上のリージョンにある既存のバケットです。名前にドットを含まないものに限ります。Amazon Transcribe を使うときだけ必要です。videoassessment-aifeedback/ を 1 日で削除するライフサイクルルールを付けておくと安心です。';
$string['awssecretaccesskey'] = 'シークレットアクセスキー';
$string['awssecretaccesskey_desc'] = 'アクセスキーを作成したときに、AWS が一度だけ表示する値です。';
$string['awssettings'] = 'Amazon Web Services';
$string['awssettings_desc'] = '上で Amazon Bedrock か Amazon Transcribe を選んだときに使います。Bedrock はプロンプトを保存せず、学習にも使いません。Amazon Transcribe は、AWS Organizations で Transcribe の AI サービスのオプトアウトポリシーを設定しない限り、音声を AWS のサービス改善に使うことがあります。実際の学生の録音を扱う前に設定してください。';
$string['backupdefaults'] = 'バックアップデフォルト';
$string['backupusers'] = 'ユーザデータを含む';
$string['backupusersdesc'] = 'バックアップにユーザデータ (ビデオ、評定) を含むかどうか、デフォルトを設定します。';
$string['before'] = '前';
$string['beforeafter'] = '前/後';
$string['beforeclass'] = 'クラス';
$string['beforeduedate'] = '締切日前';
$string['beforegrade'] = '前評価';
$string['beforelabel'] = '前';
$string['beforemarks'] = '前スコア';
$string['beforepeer'] = 'ピア';
$string['beforeself'] = '自己';
$string['beforeteacher'] = '教師';
$string['beforetraining'] = 'トレーニング事前テスト';
$string['beforevideo'] = '前ビデオ';
$string['bonuspercentage'] = 'ボーナスパーセンテージ';
$string['bonuspercentage_help'] = '最終成績のうち、公平性ボーナスとして割り当てる割合です。このボーナスは合計点に加算されます。たとえば 10% に設定すると、学生は教師の評価と比べてどれだけ公平に採点したかに応じて、最大 10% の追加点を得られます。';
$string['bulkstatus_complete'] = '完了';
$string['bulkstatus_converting'] = '変換中';
$string['bulkstatus_error'] = 'エラー';
$string['bulkstatus_queued'] = '待機中';
$string['bulkstatus_uploading'] = 'アップロード中';
$string['bulkvideoupload'] = '一括ビデオアップロード';
$string['calendardue'] = '{$a}の締切';
$string['calendargradingdue'] = '{$a}の評価締切';
$string['changetraingingwarning'] = 'トレーニング変更警告';
$string['changeuploadtype'] = 'アップロードタイプを変更';
$string['class'] = 'クラス';
$string['classassessments'] = 'クラス評価';
$string['classgrading'] = 'クラス全体評価';
$string['classgrading_help'] = 'クラス全体の学生がライブパフォーマンスを視聴し、リアルタイムで評価したい場合は、この機能を使用してください。クラス全体評価をオンにするには、「クラス評価を開く」をクリックしてください。デフォルトは「クラス評価を閉じる」です。すべての学生の成績が1つの平均成績に合計されます。';
$string['clickonthe'] = 'クリックしてください';
$string['close'] = 'クラス評価を閉じる';
$string['command_validator_disallowed_character'] = 'コマンドに許可されていない文字が含まれています。英数字、空白、および _ - . / = { } \' のみが使用可能です。';
$string['command_validator_empty'] = 'コマンドを空にすることはできません。';
$string['command_validator_forbidden_substring'] = 'コマンドに禁止された文字列が含まれています: {$a}。シェルのメタ文字は使用できません。';
$string['command_validator_input_placeholder'] = 'コマンドには {INPUT} プレースホルダーをちょうど1回含めてください。';
$string['command_validator_must_invoke_ffmpeg'] = 'コマンドは最初のトークンとして ffmpeg バイナリを呼び出す必要があります。';
$string['command_validator_must_invoke_mp4box'] = 'コマンドは最初のトークンとして MP4Box バイナリを呼び出す必要があります。';
$string['command_validator_output_placeholder'] = 'コマンドには {OUTPUT} プレースホルダーをちょうど1回含めてください。';
$string['comment'] = 'コメント';
$string['confirmdeletegrade'] = 'この成績を削除してもよろしいですか？';
$string['confirmdeletevideos'] = '{$a}個のビデオを削除してもよろしいですか？';
$string['course'] = 'コース';
$string['coursemisconf'] = 'コース設定が正しくありません。';
$string['courseshortnameexist'] = '短縮名は既に他のコースで使用されています';
$string['createorselectrubric'] = 'ルーブリックを作成または選択';
$string['currentgrade'] = '成績表の現在の成績';
$string['daysbefore'] = '日前';
$string['defaultcriterionbodylanguage'] = '良いボディランゲージ、表情、アイコンタクト';
$string['defaultcriterioncontent'] = '興味深く、引き込まれる内容';
$string['defaultcriterionlanguage'] = 'わかりやすい言葉づかい';
$string['defaultcriterionstructure'] = '力強い導入、つなぎ、結論';
$string['defaultcriterionvoice'] = '強勢とイントネーションのある明瞭な声';
$string['defaultrubrictemplate'] = '一般的な発表向けのクイックスタートルーブリック（変更可）';
$string['defaultrubrictemplatedesc'] = '一般的な発表向けのクイックスタートルーブリックのテンプレートです。必要に応じて変更できます。';
$string['delayedteachergrade'] = '教師評価の遅延';
$string['delayedteachergrade_help'] = '「はい」を有効にすると、学生が自己評価を完了するまで、教師の評価は学生に表示されません。これにより、評価を開始する前に教師のスコアを見ることによる学生の採点の偏りを軽減します。自己の重み付けが 0% の場合は待つべき自己評価がないため、学生には教師の評価がすぐに表示され、合計は教師が評価した時点で表示されます。ピア評価者には教師のスコアや合計は表示されません。';
$string['deleteselectedvideos'] = '選択したビデオを削除';
$string['deletevideo'] = 'ビデオを削除';
$string['deletevideos'] = '一括ビデオ削除';
$string['deletevideos_help'] = '教師はこの方法で複数のファイルを削除できます。';
$string['deletevideos_videos'] = 'ビデオ';
$string['deletevideos_videos_help'] = '選択されたすべてのビデオがアクティビティから削除されます。サーバー上のビデオデータはMoodle cronによってクリーンアップされます。';
$string['description'] = '説明';
$string['difference'] = '差';
$string['disassociate'] = '関連付け解除';
$string['diskspacetmpl'] = 'サーバーディスク容量: {$a->free} 空き / {$a->total} 合計';
$string['donotclickhere'] = 'ここをクリックしないでください。';
$string['downloadexcel'] = 'Excelで結果をダウンロード';
$string['dropvideofileshere'] = 'ビデオファイルをここにドロップ';
$string['duedate'] = '締切日';
$string['duplicateerrors'] = '複製エラー';
$string['duplicatefor'] = '複製先';
$string['duplicaterubric'] = 'ルーブリックを複製';
$string['duplicaterubric_help'] = 'この機能は、教師用に作成されたルーブリックを繰り返し、ルーブリックを自己、ピア、クラスモードの評価に複製します。';
$string['duplicatesuccess'] = '複製成功';
$string['educatornote_landscape'] = '教員の皆さまへ: 最良の結果を得るため、学習者にはスマートフォンを横向き（ランドスケープ）にして録画するよう案内してください。';
$string['embednottrusted'] = 'この外部動画は、ホスト（{$a}）が信頼できる外部動画ホストの一覧に登録されていないため、埋め込み表示されません。';
$string['embednottrusted_addhost'] = 'サイト管理者は「サイト管理 ▸ プラグイン ▸ 活動モジュール ▸ Video Assessment ▸ 信頼できる外部動画ホスト」で、このホストを許可できます。';
$string['embedopenexternal'] = '動画を新しいタブで開く';
$string['errorcapturingmedia'] = 'メディアキャプチャエラー：';
$string['errorcheckvideostodelete'] = '削除するビデオをチェックしてください。';
$string['errorgraderange'] = '0〜100 の数値を入力してください。';
$string['errorinvalidtiming'] = '無効なタイミング値';
$string['errornovideorecord'] = 'まずビデオ記録を追加してください';
$string['errorovermaximumpossiblegrade'] = '合格する成績は最大可能成績100を超えることはできません';
$string['erroruploadvideo'] = 'ビデオをアップロードしてください';
$string['event_grade_assigned'] = '成績が付与されました';
$string['event_peer_review_submitted'] = 'ピアレビューが送信されました';
$string['event_report_viewed'] = 'レポートが閲覧されました';
$string['event_video_uploaded'] = 'ビデオがアップロードされました';
$string['existingcourse'] = '既存のコースに公開';
$string['existingcourse_help'] = '（新規）以外に設定すると、ビデオは選択されたコースに公開されます。コースにリソースを追加する権限が必要です。';
$string['existingcourseornewcourse'] = '既存のコースまたは新しいコースに公開';
$string['externalvideo'] = '外部動画';
$string['failed'] = '不合格';
$string['failednotice'] = '申し訳ありません。いくつかのスコアが標準スコアから{$a->accepteddifference}%異なっていました。すべて「○」でなければなりません、「×」はありません。<br />{$a->button}';
$string['feedback'] = 'フィードバック';
$string['feedbackfrom'] = '{$a}からのフィードバック';
$string['ffmpegcommand'] = 'FFmpegコマンド';
$string['ffmpegcommanddesc'] = 'プレースホルダー付きFFmpegコマンドライン: {INPUT} {OUTPUT}';
$string['ffmpegthumbnailcommand'] = 'FFmpegサムネイルコマンド';
$string['ffmpegthumbnailcommanddesc'] = 'プレースホルダー付きFFmpegコマンドライン: {INPUT} {OUTPUT}、画像出力オプション付き';
$string['filedeleted'] = 'ファイルが削除されました。';
$string['fileuploadlinks'] = 'ファイルアップロード / リンク';
$string['fileuploads'] = 'ファイルのアップロード';
$string['finalscore'] = '最終スコア';
$string['finalscorefortable'] = '最終スコア';
$string['finishmakingrubric'] = 'ルーブリック編集を終えて評価画面へ';
$string['finishmakingrubricaction'] = 'ルーブリック作成を完了する';
$string['firstassess'] = '【初回評価】';
$string['firstassessmentbystudent'] = '学生による初回評価';
$string['firstassessmentbyteacher'] = '教師による初回評価';
$string['fullnamecourse'] = 'コース正式名';
$string['gdprcookiesuppression'] = 'トラッキングCookieを抑制する（GDPR）';
$string['gdprcookiesuppression_help'] = '有効にすると、外部動画はプライバシー強化ホスト（YouTubeはyoutube-nocookie.com、VimeoはDo-Not-Trackパラメータ）経由で埋め込まれ、学習者が再生を開始するまで動画サービスがトラッキングCookieを設定しません。GDPR遵守のため推奨します。';
$string['generalcomments'] = '一般的なコメント';
$string['grade'] = '評価';
$string['grade_grading_name'] = '採点';
$string['grade_help'] = 'このセクションは、自己/ピア/クラス/教師の成績を組み合わせる設定用です。1つの組み合わせた成績がこのクラスの成績表にアップロードされます。評価ページに移動してダウンロードリンクを見つけることで、スコア詳細をExcel形式で分析・ダウンロードできます。さらに、このセクションには自己評価を改善するための事前校正と公平性ボーナスの設定があります。';
$string['grade_rating_name'] = '評価';
$string['gradecategory'] = '成績カテゴリ';
$string['graded'] = '評価済み';
$string['gradeitem:beforeclass'] = 'クラス';
$string['gradeitem:beforepeer'] = 'ピア';
$string['gradeitem:beforeself'] = '自己';
$string['gradeitem:beforeteacher'] = '教師';
$string['gradeitem:beforetraining'] = 'トレーニング事前テスト';
$string['gradingareadefined'] = 'ルーブリックが既に存在するため複製できません';
$string['gradingmethod_help'] = 'この場面で成績の計算に使う高度な評定方法を選択します。

高度な評定を無効にして標準の評定方法に戻すには、「シンプル直接評定」を選択します。';
$string['group'] = 'グループ';
$string['groupname'] = 'グループ名';
$string['inputnewcoursename'] = '新しいコース名を入力';
$string['inputnewcourseshortname'] = '新しいコース短縮名を入力';
$string['insertintosection'] = 'セクションに挿入';
$string['installerrorffmpegdoesnotexist'] = 'ffmpegのデフォルトインストールパスが存在しません！';
$string['installerrorffmpegversionnotfound'] = 'ffmpegのバージョン番号が見つかりませんでした。ffmpegがシステムに正しくインストールされ、正常に動作しているか確認してください。';
$string['installsuccessffmpeg'] = 'ffmpegが正常に検出されました: {$a}';
$string['invalidid'] = '無効なID';
$string['invaliduploadedfile'] = 'アップロードされたファイルが無効です。';

$string['latesubmissionsaccepted'] = '{$a}まで許可';
$string['level'] = 'レベル';
$string['liststudents'] = '学生一覧';
$string['loading'] = '読み込み中...';
$string['managegrades'] = '成績管理';
$string['manageuploadedvideos'] = 'アップロードされたビデオを管理';
$string['managevideo'] = 'ビデオを管理';
$string['managevideos'] = 'ビデオを管理';
$string['managevideos_help'] = '「ビデオ管理」管理ページには9つの機能があります。デフォルト設定を変更したい場合を除き、どの機能にも触れる必要はありません。
<br />a. ビデオをアップロード
<br />b. 一括ビデオアップロード
<br />c. 一括ビデオ削除
<br />d. 関連付け
<br />e. 評価
<br />f. ピアを割り当て
<br />g. ビデオを公開
<br />h. クラスを割り当て
<br />i. ルーブリックを複製';
$string['markasreadonnotificationno'] = '通知は自動的に既読としてマークされません。';
$string['markasreadonnotificationyes'] = '通知は自動的に既読としてマークされます。';
$string['maximumpoints'] = '最大ポイント';
$string['messageprovider:aifeedback'] = '提出した動画の文字起こしと AI フィードバック';
$string['mobilequickmail'] = 'モバイルクイックメール';
$string['modgrade'] = '成績タイプ';
$string['modgrade_help'] = 'ビデオアセスメントでは、「成績タイプ」のデフォルト設定を変更しないでください。成績タイプは「ポイント」で、最大成績は「100」です。設定を変更すると、ビデオアセスメントシステムが動作しなくなる可能性があります。';
$string['modulename'] = 'ビデオアセスメント';
$string['modulenameplural'] = 'ビデオアセスメント';
$string['mp4boxcommand'] = 'MP4Boxコマンド';
$string['mp4boxcommanddesc'] = 'MP4ビデオのプログレッシブ再生を可能にするMP4Boxコマンド';
$string['myvideos'] = '私のビデオ';
$string['namesort'] = '名 / 姓';
$string['no'] = 'いいえ';
$string['nomoresubmissionsaccepted'] = '延長が許可された参加者のみ許可';
$string['nopeergroup'] = 'まだピアグループがありません';
$string['nostudentsingroup'] = 'このコースには学生がいません。';
$string['notattempted'] = '未試行';
$string['notext'] = 'テキストなし';
$string['notgradedyet'] = 'まだ評価されていません。';
$string['notificationcarriergroup'] = '通知キャリア';
$string['notificationcarriergroup_help'] = '通知には2つの選択肢があります：サイトに登録されたMoodleメールアドレス、またはモバイルクイックメール（携帯電話のメールアドレスを使用するためのオプションブロック）。1つまたは両方を選択できます。';
$string['notificationcontenttypegroup'] = '通知内容';
$string['notificationmessagesent'] = '通知メッセージが送信されました';
$string['notifications'] = '通知';
$string['notifications_help'] = '通知は評価情報を学生のメール受信箱またはモバイルクイックメールアドレスに送信します。4種類の通知があります：
<br />a. 教師コメント通知
<br />b. ピアコメント通知
<br />c. リマインダー通知
<br />d. ビデオアップロード/再アップロード通知';
$string['notificationssendtype'] = '通知キャリア';
$string['notifystudent'] = '学生に通知';
$string['notsupportedbrowser'] = 'このブラウザはサポートされていません';
$string['novideo'] = 'ビデオなし';
$string['numberofpeerassessors'] = 'ピア評価者の人数';
$string['numberofpeers'] = 'ピア数';
$string['offairnessbonus'] = '公平性ボーナスの';
$string['ofteacherscore'] = '教師スコアの = ';
$string['onduedate'] = '締切日';
$string['onpeerassessment'] = 'ピア評価時';
$string['onselfassessment'] = '自己評価時';
$string['onselfassessmentwithcomments'] = '20語のコメント付き自己評価時';
$string['ontopoftotal'] = '合計の上に';
$string['onvideouploaded'] = 'ビデオアップロード時';
$string['open'] = 'クラス評価を開く';
$string['operations'] = '操作';
$string['or'] = 'または';
$string['order'] = '順序';
$string['orderasc'] = '昇順';
$string['orderdesc'] = '降順';
$string['originalname'] = '元の名前';
$string['passed'] = '合格';
$string['passednotice'] = 'おめでとうございます！すべてのスコアが標準スコアに近いです！<br />{$a}評価に進んでください。';
$string['path'] = 'パス';
$string['pause'] = '一時停止';
$string['peer'] = 'ピア';
$string['peerassessments'] = 'ピア評価';
$string['peerassessors'] = 'ピア評価者';
$string['peerassign_confirmcourse'] = 'すべてのピアの割り当てをリセットし、各学生にランダムなピアを {$a} 人割り当てます。続行しますか？';
$string['peerassign_confirmgroup'] = '「{$a->group}」の全メンバーのピアの割り当てをリセットし、グループ内からランダムなピアを {$a->count} 人割り当てます。続行しますか？';
$string['peerassign_groupempty'] = 'このグループにはメンバーがいません。';
$string['peerassign_groupnotfound'] = 'グループが見つかりません。もう一度お試しください。';
$string['peerassign_groupsize'] = 'このグループのメンバーは {$a->members} 人なので、1 人あたりのピアは最大 {$a->max} 人です。';
$string['peerassign_invalidgroup'] = '選択したグループが無効です。もう一度お試しください。';
$string['peerassign_notenoughmembers'] = 'グループ「{$a->group}」のメンバーが足りないため、各メンバーにピアを {$a->count} 人割り当てられません。';
$string['peerassign_notenoughstudents'] = '学生が足りないため、1 人あたり {$a} 人のピアを割り当てられません。';
$string['peerassignmentrequired'] = 'ピア % が 0 より大きい場合、またはピア評価の数が 0 より大きい場合は、ピア評価者を割り当てる必要があります。ピアを割り当てるか、両方の値を 0 にしてください。';
$string['peercomentnotificationlabel'] = 'ピアコメント通知';
$string['peerfairnessbonus'] = 'ピア公平性ボーナス';
$string['peerfairnessbonus_help'] = 'ピア公平性ボーナスは、「公平に」スコアを付ける学生、つまり、すべてのスコアが「100」や「0」ではなく、教師が採点しているものにかなり近いスコアを付ける学生に報酬を与えます。このツールの設定オプションには、最終スコアの何%をボーナスとして割り当てるかを決定し、教師のスコアへの近さに基づいて学生がそのボーナスの何%を受け取るかを決定することが含まれます。';
$string['peerfairnessbonusfortable'] = '+ピア公平性<br>ボーナス';
$string['peergroup'] = 'ピアグループ';
$string['peerratings'] = 'ピア評価';
$string['peers'] = 'ピア';
$string['peertnotificationtemplate'] = '[[学生名]]さんへ、
お疲れ様です！クラスメートの一人があなたのプレゼンテーションビデオを確認し、いくつかのスコアとコメントを作成しました。以下がそれらです：
[[課題名を挿入]] [[現在の日付を挿入]]
このレポートへのリンクです：[[評価を表示する学生ページへのリンクを挿入]]
**クラスメートは公平にスコアを付けるとボーナスを受け取ります**
質問があれば私にメールを送ってください [[教師メールアドレス]]
よろしくお願いします、
[[教師名]]';
$string['pleasechoosegradingareas'] = '評価エリアを選択してください';
$string['pleasechoosevideos'] = 'ビデオを選択してください';
$string['pleasedefinerubricforteacher'] = '教師用のルーブリックを定義してください';
$string['pluginadministration'] = 'ビデオアセスメント管理';
$string['pluginname'] = 'ビデオアセスメント';
$string['preventlate'] = '遅延提出を防ぐ';
$string['preventvideouploads'] = '動画のアップロードを禁止';
$string['preventvideouploads_help'] = '有効にすると、学生はこの活動に動画をアップロードできません。';
$string['previewvideo'] = 'ビデオをプレビュー';
$string['printreport'] = 'レポートを印刷';
$string['printrubrics'] = 'すべてのルーブリックレポートを印刷';
$string['printview'] = '印刷ビューを開く';
$string['privacy:metadata:aitranscription'] = 'サイトが OpenAI 互換の文字起こしエンドポイントを使う場合、学習者の録音はそこに送られ、文字に起こされます。';
$string['privacy:metadata:aitranscription:audio'] = '録音した音声';
$string['privacy:metadata:aitranscription:language'] = '話す言語（教員が指定した場合）';
$string['privacy:metadata:aws'] = 'サイトが Amazon Web Services を使う場合、録音は Amazon Transcribe に（サイトの S3 バケットを経由し、文字起こし後に削除）、文字起こしは Amazon Bedrock に送られます。';
$string['privacy:metadata:aws:audio'] = '録音した音声（Amazon Transcribe）';
$string['privacy:metadata:aws:language'] = '話す言語（教員が指定した場合、Amazon Transcribe）';
$string['privacy:metadata:aws:transcript'] = '文字起こし、教員が書いた課題の説明と目標語（Amazon Bedrock）';
$string['privacy:metadata:core_ai'] = 'サイトが Moodle の AI プロバイダを使う場合、学習者の録音から起こした文字は Moodle の AI サブシステムを通じてサイトの AI プロバイダに送られ、各リクエストが記録されます。';
$string['privacy:metadata:core_files'] = 'AI スピーチフィードバックの録音はファイルとして保存されます。';
$string['privacy:metadata:core_message'] = '学習者には、提出した動画ごとの文字起こしと AI のコメントを Moodle の通知で送ります。';
$string['privacy:metadata:videoassessment'] = 'ビデオアセスメントファイルに関する情報。';
$string['privacy:metadata:videoassessment:class'] = 'クラスの数。';
$string['privacy:metadata:videoassessment:course'] = 'コースID番号。';
$string['privacy:metadata:videoassessment:intro'] = 'ファイルに関する詳細。';
$string['privacy:metadata:videoassessment:name'] = 'コースの名前。';
$string['privacy:metadata:videoassessment:ratingpeer'] = 'ピアによる評価。';
$string['privacy:metadata:videoassessment:ratingself'] = 'ユーザー自身による評価。';
$string['privacy:metadata:videoassessment:ratingteacher'] = '先生による評価。';
$string['privacy:metadata:videoassessment:timemodified'] = '最終変更時刻。';
$string['privacy:metadata:videoassessment:trainingdesc'] = 'トレーニングについての説明。';
$string['privacy:metadata:videoassessment_aggregation'] = 'ビデオアセスメントの集計に関する情報。';
$string['privacy:metadata:videoassessment_aggregation:timemodified'] = '最終更新時刻。';
$string['privacy:metadata:videoassessment_aggregation:timing'] = 'ビデオアセスメントの集約時間。';
$string['privacy:metadata:videoassessment_aggregation:userid'] = 'このビデオアセスメント集約の対象となるユーザー。';
$string['privacy:metadata:videoassessment_aggregation:videoassessment'] = 'ビデオアセスメントID。';
$string['privacy:metadata:videoassessment_aifb_attempts'] = 'AI フィードバックのために送った録音';
$string['privacy:metadata:videoassessment_aifb_attempts:feedback'] = '録音に対する AI のコメント';
$string['privacy:metadata:videoassessment_aifb_attempts:timecreated'] = '録音した日時';
$string['privacy:metadata:videoassessment_aifb_attempts:timeviewed'] = '学習者がフィードバックを初めて読んだ日時';
$string['privacy:metadata:videoassessment_aifb_attempts:transcript'] = '録音から起こした文字';
$string['privacy:metadata:videoassessment_aifb_attempts:userid'] = '録音した学習者';
$string['privacy:metadata:videoassessment_grade_items'] = 'グレード一覧。';
$string['privacy:metadata:videoassessment_grade_items:gradeduser'] = '評価するユーザー。';
$string['privacy:metadata:videoassessment_grade_items:type'] = 'グレード名またはグレードの種類。';
$string['privacy:metadata:videoassessment_grade_items:videoassessment'] = 'ビデオアセスメントID。';
$string['privacy:metadata:videoassessment_grades'] = 'ビデオに関する評価記録。';
$string['privacy:metadata:videoassessment_grades:grade'] = 'グレード番号。';
$string['privacy:metadata:videoassessment_grades:gradeitem'] = 'グレーディング ID';
$string['privacy:metadata:videoassessment_grades:submissioncomment'] = '成績についてのコメント。';
$string['privacy:metadata:videoassessment_grades:timemarked'] = 'グレーディングエントリー時間。';
$string['privacy:metadata:videoassessment_grades:videoassessment'] = 'ビデオアセスメントID。';
$string['privacy:metadata:videoassessment_peers'] = 'ピアパートナー情報。';
$string['privacy:metadata:videoassessment_peers:peerid'] = 'ピア ID。';
$string['privacy:metadata:videoassessment_peers:userid'] = 'ピアパートナーユーザーID。';
$string['privacy:metadata:videoassessment_peers:videoassessment'] = 'ビデオアセスメントID。';
$string['privacy:metadata:videoassessment_report_views'] = '各学生が自分の評価レポートを最後に開いた日時。';
$string['privacy:metadata:videoassessment_report_views:timeviewed'] = '学生がレポートを最後に開いた日時。';
$string['privacy:metadata:videoassessment_report_views:userid'] = 'レポートを開いた学生。';
$string['privacy:metadata:videoassessment_report_views:videoassessment'] = 'ビデオアセスメントID。';
$string['privacy:metadata:videoassessment_sort_items'] = '並べ替え項目のリスト。';
$string['privacy:metadata:videoassessment_sort_items:itemid'] = 'アイテムIDを並べ替える。';
$string['privacy:metadata:videoassessment_sort_items:type'] = '並べ替え項目の種類。';
$string['privacy:metadata:videoassessment_sort_order'] = '並べ替え項目の並べ替え順序。';
$string['privacy:metadata:videoassessment_sort_order:sortitemid'] = '並べ替え項目のID。';
$string['privacy:metadata:videoassessment_sort_order:userid'] = 'この並べ替え可能なアイテムの対象者。';
$string['privacy:metadata:videoassessment_video_assocs'] = 'ビデオ課題。';
$string['privacy:metadata:videoassessment_video_assocs:associationid'] = 'この動画に関連するユーザー。';
$string['privacy:metadata:videoassessment_video_assocs:timemodified'] = '最終更新日時。';
$string['privacy:metadata:videoassessment_video_assocs:videoassessment'] = 'ビデオアセスメントID。';
$string['privacy:metadata:videoassessment_video_assocs:videoid'] = 'ビデオストレージID。';
$string['privacy:metadata:videoassessment_videos'] = 'アップロードされた動画に関する情報。';
$string['privacy:metadata:videoassessment_videos:filename'] = 'ビデオファイルのサーバー名。';
$string['privacy:metadata:videoassessment_videos:filepath'] = 'ビデオファイルのパス。';
$string['privacy:metadata:videoassessment_videos:originalname'] = 'アップロードされたビデオファイルの名前。';
$string['privacy:metadata:videoassessment_videos:timecreated'] = 'ファイルのアップロード時刻。';
$string['privacy:metadata:videoassessment_videos:timemodified'] = 'ファイルの最終変更時刻。';
$string['privacy:metadata:videoassessment_videos:videoassessment'] = 'ビデオアセスメントID。';
$string['processingrecording'] = '録画を処理しています...';
$string['publishvideos'] = 'ビデオを公開';
$string['publishvideos_help'] = 'この段階では、すべてのパフォーマンスが評価された後、教師は長期保存のためにビデオを選択できます。これらのビデオは、サイト内の別の新しく作成されたコースに公開されます。';
$string['publishvideos_videos'] = 'ビデオ';
$string['publishvideos_videos_help'] = '選択されたビデオは既存のコースまたは新しいコースに公開されます。';
$string['publishvideostocourse'] = 'コースにビデオを公開';
$string['quickSetup'] = 'クイックセットアップ';
$string['quickSetup_help'] = 'クイックセットアップ';
$string['ratingclass'] = 'クラス評価';
$string['ratingclass_help'] = 'この評価はビデオ録画では使用されませんが、すべてのクラスメートがスコアを付け、コメントを提供するライブパフォーマンス用です。通常は0%で、オンにしても、クラス全体の評価の目的は聴衆を忙しくさせ、ルーブリックを学習させることです。評価メニューでオンにする必要があります。レポートでは、クラス平均スコアは通常「黄色」で表示されます。';
$string['ratingpeer'] = 'ピア重み付け';
$string['ratingpeer_help'] = '学生の総合成績におけるピア評価の重み付けを設定します。複数のピアが学生を評価でき（最大3人）、ピアの平均スコアが表示されます。レポートでは、ピアのスコアは通常「青」色で表示されます。';
$string['ratings'] = '評価';
$string['ratings_help'] = '自己/ピア/クラス/教師評価を組み合わせる際、教師は各評価タイプの重み付けを100%以内で設定できます。典型的な重み付けは教師80%、自己10%、ピア10%、クラス0%などです。パーセンテージの合計は100%でなければならず、そうでない場合は警告が表示されます。教師を唯一の評価者にしたい場合は、教師100%、自己0%、ピア0%、クラス0%のように設定してください。';
$string['ratingself'] = '自己重み付け';
$string['ratingself_help'] = '学生の総合成績における自己評価の重み付けを設定します。自己評価は他のスコアに影響されることが多いため、学生が自己評価を完了するまで教師のスコアは表示されません。自己スコアは通常「赤」色で表示されます。0% にすると自己評価は無効になり、学生に自己評価ボタンは表示されません。';
$string['ratingteacher'] = '教師重み付け';
$string['ratingteacher_help'] = '学生の総合成績における教師の評価の重み付けを設定します。複数の教師が学生を評価でき、教師の平均スコアが表示されます。教師が唯一の評価者である場合は、この設定を100%にし、他をすべて0%にしてください。教師のスコアは通常「緑」色で表示されます。';
$string['readyforuse'] = '使用準備完了';
$string['reallydeletevideo'] = 'このビデオを削除してもよろしいですか？';
$string['reallyresetallpeers'] = 'ピア割り当てをリセットしてランダムに再割り当てします。続行しますか？';
$string['recordnewvideo'] = '新しい動画を録画(最大録画時間: 2分)';
$string['recordnewvideo_help'] = 'この場で、このデバイスのカメラを使って新しい動画を直接録画します。別のアプリやファイルは不要です。このオプションを選ぶと、ブラウザがカメラとマイクの使用許可を求めるので許可し、表示される録画・停止ボタンを使ってください。録画は2分までに制限されており、ファイルを小さく保ちアップロードを速くします。停止すると、自動的にアップロードと変換が行われます。スマートフォンでは横向き(水平)で持つと最良の結果が得られます。';
$string['recordradios'] = '新しいビデオを録画';
$string['recordradios_help'] = '新しいビデオを録画は、評価のためにビデオを直接録画するためのものです。
この機能は、コンピューターまたは携帯電話のカメラにアクセスしてビデオ録画を開始します。
対照的に、「ビデオファイルをアップロード」選択は、以前に録画したビデオを選択してアップロードできるように、ファイルの写真/ビデオライブラリに移動します。
<br/>*録画停止ボタンをクリックしてから、自動的にアップロードしてください*';
$string['registeredemail'] = '登録メール';
$string['remark'] = '備考';
$string['reminder_notifition_mail_cron'] = 'リマインダー通知メールcron';
$string['remindernotification'] = 'リマインダー通知';
$string['remindernotificationtemplate'] = '[[学生名]]さんへ、
プレゼンテーションを視聴し、確認しましたか？
締切日は6月x日です。以下がリンクです：
[[自己評価ページへのリンクを挿入]]
スコアと同様に、少なくとも3つのコメントを書くことを忘れないでください。
質問があれば私にメールを送ってください [[教師メールアドレス]]。ありがとうございます！
よろしくお願いします、
[[教師名]]';
$string['report'] = 'レポート';
$string['reportnew'] = '新しいレポートがあります';
$string['reportviewed'] = 'レポート確認済み';
$string['resetsubmission'] = '動画 / リンクと評価を削除';
$string['resetsubmissionconfirm'] = '{$a} さんの動画 / リンクと、それに対する自己・ピア・教師のすべての評価を削除しますか？ 学生は「動画なし」の状態に戻り、新しい動画をアップロードできるようになります。この操作は元に戻せません。';
$string['resetsubmissiondone'] = '{$a} さんの動画 / リンクとすべての評価を削除しました。学生は新しい動画をアップロードできます。';
$string['results'] = '結果';
$string['resumerecording'] = '録画再開';
$string['retakevideo'] = 'ビデオを再撮影';
$string['reuploadvideo'] = 'リンク済み / アップロード済み動画を差し替える';
$string['rubricimport'] = 'Excelからルーブリックをインポート';
$string['rubricimportbutton'] = 'ルーブリックをインポート';
$string['rubricimportcriterion'] = '評価基準';
$string['rubricimported'] = 'ルーブリックをインポートしました（評価基準 {$a} 件）。教師・自己・ピア・クラスの評価に使用します。';
$string['rubricimportexamplecriterion1'] = '強勢とイントネーションのある明瞭な声';
$string['rubricimportexamplecriterion2'] = 'わかりやすい言葉づかい';
$string['rubricimportexamplelevel1'] = '不十分';
$string['rubricimportexamplelevel2'] = 'もう少し';
$string['rubricimportexamplelevel3'] = '良い';
$string['rubricimportexamplelevel4'] = '優れている';
$string['rubricimportfailed'] = 'ルーブリックをインポートできませんでした。次の点を修正して、再度アップロードしてください。';
$string['rubricimportfile'] = 'ルーブリックのファイル';
$string['rubricimportfile_help'] = 'テンプレートと同じ形式の Excel ブック（.xlsx）または OpenDocument スプレッドシート（.ods）を選択してください。読み込むのは最初のシートのみです。古い形式（.xls）のブックは、.xlsx 形式で保存し直してから選択してください。';
$string['rubricimportintro'] = 'このアクティビティのルーブリックを表計算ソフトで作成し、アップロードします。

* 1行が1つの評価基準です。A列に評価基準を入力し、その右に各レベルを「レベルの説明」「点数」の2列ずつ（B列とC列、D列とE列、…）入力してください。
* 各評価基準には、点数の異なるレベルが2つ以上必要です。レベルの数は評価基準ごとに異なってもかまいません。
* 1行目は見出しのため、インポートしません。
* ルーブリックは教師・自己・ピア・クラスの評価に使用します。

アクティビティにルーブリックがある場合、テンプレートにはそのルーブリックが入っています。修正して再度アップロードできます。';
$string['rubricimportinuse'] = 'このルーブリックで評価済みの動画があるため、インポートで置き換えることはできません。ルーブリックの編集画面からは変更できます。';
$string['rubricimportlevel'] = 'レベル{$a}';
$string['rubricimportpoints'] = '点数';
$string['rubricimportreplaces'] = 'このアクティビティにはルーブリックがあります。インポートすると、教師・自己・ピア・クラスの評価に使用する評価基準とレベルが置き換わります。';
$string['rubricimportrowerror'] = '{$a->row}行目: {$a->error}';
$string['rubricimporttemplate'] = 'テンプレートをダウンロード';
$string['rubricimporttemplatefile'] = '{$a} ルーブリック';
$string['rubricimporttoolarge'] = '最初のシートが大きすぎるため、ルーブリックとして読み込めません。テンプレートと同じく、1行に1つの評価基準を入力してください。';
$string['rubricimportunreadable'] = 'ファイルを表計算ファイルとして読み込めませんでした。テンプレートと同じ形式の .xlsx または .ods ファイルをアップロードしてください。';
$string['rubricnotcompleted'] = '送信する前に、ルーブリックの基準をすべて評価してください。';
$string['save'] = '保存';
$string['saveandcreaterubric'] = '保存してルーブリックを作成';
$string['saveandreturntosettings'] = '保存して設定に戻る';
$string['saveassociations'] = '関連付けを保存';
$string['score'] = 'スコア';
$string['scores'] = 'スコア';
$string['seecomment'] = '[コメントを見る]';
$string['seereport'] = 'レポートを見る';
$string['seevideo'] = '[動画を見る]';
$string['selectvideoservice'] = '動画サービス';
$string['self'] = '自己';
$string['selfassessmentdisabled'] = 'この活動では自己評価を行いません(自己の重み付けが 0%)。';
$string['selfassessments'] = '自己評価';
$string['selffairnessbonus'] = '自己公平性ボーナス';
$string['selffairnessbonus_help'] = '自己公平性ボーナスは、「公平に」スコアを付ける学生、つまり、すべてのスコアが「100」や「0」ではなく、教師が採点しているものにかなり近いスコアを付ける学生に報酬を与えます。このツールの設定オプションには、最終スコアの何%をボーナスとして割り当てるかを決定し、教師のスコアへの近さに基づいて学生がそのボーナスの何%を受け取るかを決定することが含まれます。';
$string['selffairnessbonusfortable'] = '+自己公平性<br>ボーナス';
$string['selfpeer'] = '自己 / ピア';
$string['selfratings'] = '自己評価';
$string['settotalratingtoahundredpercent'] = '4つの評価（教師 + 自己 + ピア + クラス）は100%でなければなりません。';
$string['shortnamecourse'] = 'コース短縮名';
$string['simpledirectgroup'] = '採点 - シンプルダイレクト';
$string['singlevideoupload'] = '単一ビデオアップロード';
$string['sortby'] = 'ソート方法';
$string['sortid'] = 'IDでソート';
$string['sortmanually'] = '手動でソート';
$string['sortname'] = '名前でソート';
$string['startrecoding'] = '録画開始';
$string['stateinfo'] = '提出状況';
$string['stoprecording'] = '録画停止';
$string['studentrubric'] = '学生ルーブリック';
$string['studenttotal'] = '学生の合計点';
$string['submission'] = '提出';
$string['submissionby'] = '{$a}による提出';
$string['tabgrading'] = '採点';
$string['tabvideo'] = '動画';
$string['takevideo'] = 'ビデオを撮影';
$string['task_automatic_file_deletion'] = 'コース終了日のファイル自動削除';
$string['teacher'] = '教師';
$string['teacherassesstraining'] = 'トレーニング事前テストを評価';
$string['teachercomentnotificationlabel'] = '教師コメント通知';
$string['teachercommentnotification'] = '通知内容';
$string['teachercommentnotification_help'] = 'a. 教師コメント通知は、教師がコメントを作成して評価を保存するたびに学生にメールを送信します。
<br />b. ピアコメント通知：ピアがコメントを作成して評価を保存するたびに学生にメール通知を送信します。
<br />c. リマインダー通知は、学生が課題を忘れたり遅れたりしたときに与えられます。
<br />d. ビデオアップロード/再アップロード通知は、ビデオがビデオアセスメントモジュールにアップロードまたは再アップロードされるたびに教師に通知を送信します。
各タイプの通知のメールメッセージ形式は教師によって設定される必要があります。';
$string['teachernotificationtemplate'] = '[[学生名]]さんへ、
お疲れ様です！プレゼンテーションビデオを確認し、いくつかのスコアとコメントを作成しました。以下がそれらです：
[[課題名を挿入]] [[現在の日付を挿入]]
このレポートへのリンクです：[[評価を表示する学生ページへのリンクを挿入]]
6月7日にプレゼンテーションをやり直して、より良い成績を得ることができます。
質問があれば私にメールを送ってください [[教師メールアドレス]]
よろしくお願いします、
[[教師名]]';
$string['teacherratings'] = '教師評価';
$string['teacherrubric'] = '教師ルーブリック';
$string['teacherselfpeer'] = '教師/自己/ピア/クラス';
$string['templatetextfornotification'] = '通知用テンプレートテキスト';
$string['timemarked'] = 'マークされた時刻';
$string['timing'] = 'タイミング';
$string['timinggrade'] = '{$a}評価';
$string['timinglabel'] = '前/後の単語';
$string['timinglabel_help'] = 'ここに単語を入力することで、「前」と「後」のラベルをカスタマイズできます。空白のままにすると、標準の「前」と「後」が使用されます。';
$string['timingscores'] = '{$a}スコア';
$string['title'] = 'タイトル:';
$string['total'] = '合計';
$string['totalgrade'] = '総合成績';
$string['totalscore'] = '合計スコア';
$string['totalssheet'] = '合計点';
$string['training'] = 'トレーニング';
$string['trainingdesc'] = 'トレーニング説明';
$string['trainingdesc_help'] = '学生に採点方法と各ルーブリック基準での教師スコアからの許容差を教える説明を追加してください。学生は合格するためにすべて「○」（教師スコアからの許容差内）を受け取る必要があります。';
$string['trainingdeschelp'] = 'トレーニング説明テキスト';
$string['trainingdesctext'] = 'このトレーニングに合格するには、あなた（赤いスコア）は各スケールを教師のスコア（緑のスコア）のxx%以内で評価する必要があります。xx%以下であれば「○」を受け取ります。xx%を超えると「×」を受け取ります。合格するにはすべてのスケールが「○」でなければなりません。';
$string['trainingpretest'] = 'トレーニング事前テスト';
$string['trainingpretest_help'] = 'テストの採点の「校正」と同様に、このトレーニング事前テスト機能は、学生が実際の採点に進む前に、まずトレーニングテストに合格することを強制します。学生は教師が提供するアップロードされたビデオとルーブリックを視聴します。教師が事前に入力した希望スコアから決定された差（例：20%）以内でスコアを付けた場合のみ合格できます。';
$string['trainingvideo'] = 'トレーニングビデオ';
$string['trainingvideo_help'] = '学生がトレーニング事前テストで練習し、採点を完了するためのビデオをアップロードしてください。';
$string['trustedembedhosts'] = '信頼する外部動画ホスト';
$string['trustedembedhosts_help'] = '外部動画リンクは、教師やピアが採点時に読み込む埋め込みプレーヤーに変換されます。YouTube・Vimeo・Dailymotion は常に各社のプレーヤーホスト経由で埋め込まれ安全です。一方、自己ホスト型プラットフォーム(PeerTube・Esup-Pod・Opencast)や他プラットフォームの「埋め込み」リンクは、ユーザーが貼り付けたリンク内のホストをそのまま使うため、このリストでどのホストの埋め込みを許可するかを制御します(学生がフィッシングやクリックジャッキングのページを貼り付けることへの防御策です)。1行に1ホストを入力してください。ホストはサブドメインも対象になります(「univ.fr」と入力すると「media.univ.fr」も信頼されます)。「#」で始まる行はコメントです。所属機関の動画サーバのホストをここに追加してください。リストにないホストへのリンクも機能しますが、埋め込みプレーヤーではなく通常のクリック可能なリンクとして表示されます。';
$string['tryagain'] = '再試行';
$string['typeofassessment'] = '評価の種類';
$string['unassociated'] = '未関連付け';
$string['unlimited'] = '無制限';
$string['upload'] = 'アップロード';
$string['uploadedat'] = 'アップロード日時';
$string['uploadedtime'] = 'アップロード時刻';
$string['uploadfile'] = 'ビデオファイルをアップロード';
$string['uploadfile_help'] = 'デバイスに保存済みの動画ファイルをアップロードします。たとえばスマートフォンのカメラやデジタルビデオカメラで撮影し、このデバイスに転送した動画です。処理には2つの段階があります: ファイルのアップロードと変換です。変換ではファイルを約1/10のサイズに圧縮し、バックグラウンドで実行されるため、完了を待たずに画面を離れられます。変換が遅い場合はカメラが4Kに設定されている可能性があります。これは高すぎるので解像度とフレームレートを下げてください。VGAまたは720p HD、30fpsが適しています。';
$string['uploadfilename'] = 'ファイル名';
$string['uploadfilesize'] = 'サイズ';
$string['uploadingvideo'] = '動画のアップロード / リンク';
$string['uploadingvideo_help'] = '評価のために録画したパフォーマンスを3つの方法で共有できます。この画面では、学生と教師は以下ができます：
<br />1) 動画プラットフォーム(YouTube、Vimeo、PeerTube系・Esup-Pod系インスタンス、Dailymotion、Opencast、Canal-U、Ubicast Nudgis など)にすでにある動画のリンクを貼り付ける。縦向き(Shorts形式)の動画にも対応しています。
<br />2) デバイスから単一の動画ファイルをアップロードする。ファイルを小さくしアップロードを速くするため、カメラを最低解像度に設定してください。注意: オプション2と3は、「ビデオ提出」の「学生のビデオアップロードを許可」のデフォルトが「はい」に保たれ、サイト管理者が動画アップロードを無効にしていない場合のみ学生に利用可能です。また教師は「詳細オプション」内の「動画の一括アップロード」でSDカードから一括アップロードできます。
<br />3) このデバイスのカメラで新しい動画を直接録画してアップロードする。';
$string['uploadingvideonotice'] = 'ただいまアップロード中です。しばらくお待ちください';
$string['uploadmessage'] = 'あなたのビデオファイルは500MBを超えています。低い解像度でビデオを撮り直すか、小さいファイルを再アップロードしてください。';
$string['uploadmimetype'] = 'タイプ';
$string['uploadprogress'] = '進行状況';
$string['uploadstatus'] = 'ステータス';
$string['uploadvideo'] = '動画をアップロード / リンク';
$string['uploadvideo_help'] = 'ここで教師はリンクをクリックして単一のビデオファイルをアップロードできます。ファイルには1人の学生のパフォーマンスが含まれている必要があります。各パフォーマンスのビデオは別々に録画してください。ビデオアップロード中、ファイルは元のサイズの10%に圧縮されます。';
$string['uploadvideos'] = 'ビデオをアップロード';
$string['uploadyoutube'] = '外部動画リンクを挿入';
$string['uploadyoutube_help'] = '動画を動画プラットフォームにアップロードし、そのリンクをここに貼り付けてください。対応プラットフォーム:
<br />• YouTube(Shorts含む)・Vimeo — 通常の動画リンクを貼り付け
<br />• PeerTube系インスタンス(例: tubes.apps.education.fr)— /w/ を含む動画リンクを貼り付け
<br />• Esup-Pod系インスタンス — /video/ を含む動画ページのリンクを貼り付け
<br />• Dailymotion — 動画リンクまたは dai.ly 短縮リンクを貼り付け
<br />• Opencast・Canal-U・Ubicast Nudgis 等 — プラットフォームの「共有」「埋め込み」ダイアログに表示される埋め込みアドレス(/embed/ を含む、または /iframe/ で終わるアドレス)を貼り付け
<br />サーバ側の設定は不要で、リンクを貼るだけで利用できます。リンク動画は評価画面にサムネイルが表示されませんが、再生すると表示されます。';
$string['url'] = 'URL';
$string['url_error'] = '有効な動画リンクを入力してください(YouTube、Vimeo、PeerTube、Esup-Pod、Dailymotion、または各プラットフォームの埋め込みリンク)';
$string['url_help'] = 'YouTube・Vimeo・PeerTube系・Esup-Pod系・Dailymotionの動画リンク、または他の動画プラットフォームの共有ダイアログで表示される埋め込みリンクです。';
$string['usedpeers'] = 'ピア評価数';
$string['usedpeers_help'] = '教師はピア評価数を0〜3に設定できます。評価メニューで、教師はピアを自動または手動で割り当てることができます。デフォルトは常に「0」ピアですが、ピア評価のパーセンテージが0%を超えて割り当てられた場合は、デフォルトが「1」になり、1〜3で手動で再設定できます。';
$string['usedpeerserror'] = 'ピア評価者の人数は 0 以上の整数で入力してください。';
$string['video'] = 'ビデオ';
$string['videoalreadyassociated'] = '{$a}は既にビデオに関連付けられています。';
$string['videoassessment:addinstance'] = '新しいビデオアセスメントを追加';
$string['videoassessment:associate'] = '一括アップロードされたビデオをユーザーに関連付け';
$string['videoassessment:bulkupload'] = '一括ビデオアップロード';
$string['videoassessment:bulkupload_help'] = '教師は複数のビデオファイルをこのウィンドウにドラッグできます。ファイルは順番にアップロードされ、変換されます。解像度によっては10〜20ファイルで1時間かかる場合があります。効率的な処理には大きすぎ、パフォーマンス評価の目的には不要なため、4Kなどの高解像度ビデオは避けてください。VGA品質または720HD 30fpsが推奨されます。テストでは、すべてのビデオ形式が互換性がありました。';
$string['videoassessment:exportownsubmission'] = '自分の提出をエクスポート';
$string['videoassessment:fetchcourses'] = 'ビデオ公開用のコース一覧にアクセス';
$string['videoassessment:fetchsections'] = 'ビデオ公開用のコースセクションにアクセス';
$string['videoassessment:grade'] = 'ビデオアセスメントを評価';
$string['videoassessment:gradepeer'] = 'ピアビデオアセスメントを評価';
$string['videoassessment:managesorting'] = '学生の並び順を管理';
$string['videoassessment:submit'] = 'ビデオアセスメントを提出';
$string['videoassessment:view'] = 'ビデオアセスメントを表示';
$string['videoassessment:viewcomments'] = '評価コメントを表示';
$string['videoassessmentname'] = 'ビデオアセスメント名';
$string['videoassessmentnotfound'] = 'ビデオアセスメントが見つかりません。';
$string['videochangedduringassessment'] = '評価中に動画が差し替え・削除されたため、評価は保存されませんでした。現在の動画をあらためて評価してください。';
$string['videoconversionfailed'] = 'この動画は変換できなかったため表示できません。もう一度アップロードしてください。繰り返し失敗する場合は、サイト管理者に連絡してください。';
$string['videoconverting'] = 'アップロードされた動画は現在バックグラウンドで変換処理中です。処理が完了すると自動的に表示されます。再アップロードの必要はありません。';
$string['videoembedtitle'] = '{$a->provider} の動画（{$a->host}）';
$string['videoformat'] = 'ビデオ形式';
$string['videoformatdesc'] = 'ビデオ形式';
$string['videolocked'] = 'この動画はすでに評価されているため、変更できません。差し替えが必要な場合は教師に相談してください。';
$string['videolockedteacher'] = 'この学生の動画はすでに評価されているため、直接差し替えることはできません。先にスコア一覧の「動画 / リンクと評価を削除」を使ってください。';
$string['videonotfound'] = 'ビデオが見つかりません。';
$string['videonotificationtemplate'] = '[[教師名]]さんへ、
[[学生名]]がビデオファイルをアップロードしました。
それを視聴し、評価するには、以下に移動してください：[[自己評価ページへのリンクを挿入]]
よろしくお願いします、
https://moodle.sgu.ac.jp';
$string['videopublishing'] = '動画の公開';
$string['videos'] = 'ビデオ';
$string['videoservice_dailymotion'] = 'Dailymotion';
$string['videoservice_esuppod'] = 'Esup-Pod';
$string['videoservice_opencast'] = 'Opencast';
$string['videoservice_other'] = 'その他(埋め込みリンクを貼り付け)';
$string['videoservice_peertube'] = 'PeerTube(例: Tubes)';
$string['videoservice_vimeo'] = 'Vimeo';
$string['videoservice_youtube'] = 'YouTube';
$string['videoservicehint'] = '次のような動画リンクを貼り付けてください:';
$string['videostatusconversionfailed'] = '変換に失敗しました。もう一度アップロードしてください。';
$string['videostatusconverting'] = '変換中です。完了すると、ここに自動で表示されます。';
$string['videosubmissions'] = '動画の提出';
$string['videouploadforthefirsttime'] = '学生が初回ビデオアップロード時';
$string['videouploadnotificationlabel'] = 'ビデオアップロード/再アップロード通知';
$string['viewassessmentsofmyvideo'] = '私のビデオの評価を表示';
$string['viewassociatedvideos'] = '関連付けられたビデオを表示';
$string['viewresult'] = '結果を表示';
$string['weighting'] = '重み付け';
$string['whatinfomationtosend'] = '送信する情報';
$string['whatinfomationtosendcontents'] = '<div class="max-with">[[学生名]]<br/>[[VA課題名]]<br/>[[現在の日付]]<br/>[[評価レポート全体を表示するリンク]]->レポートを表示<br/>[[教師メールアドレス]]<br/>[[教師名]]</div>';
$string['whenevervideoupload'] = '学生がビデオを再アップロードするたび';
$string['whentosendnotification'] = 'いつ通知を送信するか';
$string['within'] = '以内';
$string['xfeedback'] = '{$a}フィードバック';
$string['xunassignedstudents'] = '{$a}未割り当て学生';
$string['yes'] = 'はい';
