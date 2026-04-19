<!DOCTYPE html>
<html>
<head>
<?php 
  /*
    This includes the common external CSS, JS files
    and meta HTML tags
  */
  require_once("include.php"); 
?>
<title>ISL : Avatar Page</title>
<meta http-equiv="Access-Control-Allow-Origin" content="*">
<meta http-equiv="Access-Control-Allow-Methods" content="GET">
<link rel="stylesheet" href="css/cwasa.css">
<script type="text/javascript" src="avatar_files/allcsa.js"></script>

<!-- Next script is used for English to hindi conversion on the fly; starts here -->

<script src="https://www.google.com/jsapi" type="text/javascript"></script>        
<script type="text/javascript">
  function onLoad(){
    if (!(window.google && google.elements && google.elements.transliteration)) {
      return;
    }

    var options = {
      sourceLanguage: google.elements.transliteration.LanguageCode.ENGLISH,
      destinationLanguage: [google.elements.transliteration.LanguageCode.HINDI],
      shortcutKey: 'ctrl+g',
      transliterationEnabled: true
    };
    var control = new google.elements.transliteration.TransliterationControl(options);
    control.makeTransliteratable(['transliterateTextarea']);
  }

  try {
    if (window.google && google.load) {
      google.load("elements", "1", {
        packages: "transliteration"
      });
      if (google.setOnLoadCallback) {
        google.setOnLoadCallback(onLoad);
      }
    }
  } catch (e) {
    console.warn("Google transliteration disabled.", e);
  }

  function myread(){
      var text=document.conversion.transliterateTextarea;
      var tcontent=text.value;
      window.alert(tcontent);
      return tcontent;
  }
</script>
<!-- script for english to hindi conversion on fly ENDS here -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Syne:wght@600;700;800&display=swap">
<style>
  :root {
    --bg-0: #040b1b;
    --bg-1: #091633;
    --bg-2: #10264d;
    --panel: rgba(10, 22, 48, 0.68);
    --panel-soft: rgba(18, 36, 72, 0.55);
    --line: rgba(110, 175, 214, 0.24);
    --text-strong: #e6f8ff;
    --text-normal: #b7d6e7;
    --text-muted: #7ea8be;
    --teal: #29d2c5;
    --teal-strong: #17b8aa;
    --teal-soft: rgba(41, 210, 197, 0.2);
    --danger: #ff7f89;
    --ok: #4ce3a1;
    --idle: #95aac6;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin-top: 0 !important;
    min-height: 100vh;
    font-family: "DM Sans", sans-serif;
    color: var(--text-normal);
    background:
      radial-gradient(circle at 18% 20%, rgba(25, 62, 120, 0.42), transparent 42%),
      radial-gradient(circle at 82% 78%, rgba(14, 125, 136, 0.26), transparent 46%),
      linear-gradient(145deg, var(--bg-0) 0%, var(--bg-1) 52%, var(--bg-2) 100%);
    overflow-x: hidden;
  }

  body::before {
    content: "";
    position: fixed;
    inset: 0;
    pointer-events: none;
    background-image:
      linear-gradient(rgba(117, 177, 214, 0.08) 1px, transparent 1px),
      linear-gradient(90deg, rgba(117, 177, 214, 0.08) 1px, transparent 1px),
      radial-gradient(circle, rgba(88, 164, 203, 0.13) 1px, transparent 1px);
    background-size: 28px 28px, 28px 28px, 14px 14px;
    background-position: 0 0, 0 0, 7px 7px;
    opacity: 0.35;
    z-index: 0;
  }

  .loading-screen {
    position: fixed;
    inset: 0;
    z-index: 20;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(3, 10, 24, 0.86);
    backdrop-filter: blur(4px);
  }

  .loading-pill {
    padding: 12px 22px;
    border-radius: 999px;
    color: var(--text-strong);
    background: rgba(15, 35, 70, 0.88);
    border: 1px solid rgba(98, 175, 208, 0.36);
    box-shadow: 0 14px 36px rgba(4, 12, 28, 0.45);
    font-weight: 600;
  }

  .dashboard-shell {
    position: relative;
    z-index: 1;
    padding: 14px;
  }

  .dashboard-grid {
    display: grid;
    grid-template-columns: minmax(320px, 430px) minmax(0, 1fr);
    gap: 16px;
    align-items: start;
  }

  .glass-card {
    background: var(--panel);
    border: 1px solid var(--line);
    border-radius: 18px;
    box-shadow: 0 18px 48px rgba(1, 8, 20, 0.46);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
  }

  .input-card {
    position: sticky;
    top: 12px;
    max-height: calc(100vh - 24px);
    overflow: auto;
    padding: 18px;
  }

  .input-card::-webkit-scrollbar {
    width: 8px;
  }

  .input-card::-webkit-scrollbar-thumb {
    background: rgba(72, 139, 176, 0.55);
    border-radius: 10px;
  }

  .panel-head h1 {
    margin: 0;
    color: var(--text-strong);
    font-family: "Syne", sans-serif;
    font-size: 30px;
    letter-spacing: 0.02em;
  }

  .panel-head p {
    margin: 6px 0 14px;
    color: var(--text-muted);
    font-size: 14px;
  }

  .language-toggle {
    display: inline-flex;
    padding: 4px;
    gap: 4px;
    border-radius: 999px;
    background: rgba(7, 18, 42, 0.72);
    border: 1px solid rgba(85, 151, 188, 0.35);
    margin-bottom: 14px;
  }

  .lang-pill {
    border: none;
    border-radius: 999px;
    background: transparent;
    color: var(--text-muted);
    padding: 8px 14px;
    font-weight: 700;
    letter-spacing: 0.02em;
    transition: all 0.22s ease;
  }

  .lang-pill.active {
    background: linear-gradient(135deg, var(--teal), #5fe9de);
    color: #03252a;
    box-shadow: 0 8px 18px rgba(28, 199, 184, 0.32);
  }

  .lang-pane label {
    color: var(--text-strong);
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 6px;
    display: block;
  }

  .translator-textarea {
    width: 100%;
    min-height: 170px;
    border-radius: 14px;
    border: 1px solid rgba(103, 165, 202, 0.35);
    background: rgba(5, 16, 38, 0.86);
    color: #d7f7ff;
    padding: 14px;
    font-size: 15px;
    line-height: 1.55;
    font-family: Consolas, "Courier New", monospace;
    resize: vertical;
    box-shadow: inset 0 0 0 1px rgba(17, 38, 72, 0.85);
  }

  .translator-textarea:focus {
    outline: none;
    border-color: rgba(41, 210, 197, 0.8);
    box-shadow: 0 0 0 3px rgba(41, 210, 197, 0.18);
  }

  .input-stats {
    margin-top: 8px;
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: var(--text-muted);
  }

  .action-toolbar {
    margin-top: 14px;
    display: flex;
    gap: 8px;
  }

  .action-btn {
    border: 1px solid transparent;
    border-radius: 12px;
    padding: 10px 14px;
    font-weight: 700;
    letter-spacing: 0.02em;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
  }

  .action-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }

  .action-btn:hover:not(:disabled) {
    transform: translateY(-1px);
  }

  .action-primary {
    background: linear-gradient(135deg, var(--teal), #5ee8dd);
    color: #032126;
    box-shadow: 0 10px 24px rgba(28, 201, 186, 0.34);
  }

  .action-secondary {
    background: rgba(12, 35, 69, 0.9);
    color: #d8eff8;
    border-color: rgba(122, 178, 211, 0.35);
  }

  .action-ghost {
    background: transparent;
    color: #c4dded;
    border-color: rgba(117, 170, 199, 0.45);
  }

  .speech-hint {
    margin-top: 10px;
    color: #b6d2e8;
    font-size: 12px;
    padding: 8px 10px;
    border-radius: 10px;
    background: rgba(22, 44, 82, 0.62);
    border: 1px solid rgba(92, 152, 185, 0.35);
  }

  .tokenizer-wrap {
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid rgba(95, 149, 182, 0.25);
  }

  .tokenizer-title {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--text-muted);
    margin-bottom: 8px;
  }

  .tokenizer-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .token-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 999px;
    border: 1px solid rgba(95, 167, 199, 0.4);
    background: rgba(8, 24, 51, 0.82);
    color: #d8f4ff;
    font-size: 12px;
  }

  .token-chip .token-index {
    font-weight: 700;
    color: var(--teal);
    opacity: 0.9;
  }

  .token-chip.placeholder {
    border-style: dashed;
    color: var(--text-muted);
  }

  .avatar-card {
    position: relative;
    height: calc(100vh - 28px);
    min-height: 520px;
    overflow: hidden;
    padding: 0;
  }

  .avatar-hud {
    position: absolute;
    top: 14px;
    left: 14px;
    right: 14px;
    z-index: 4;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(8, 20, 44, 0.68);
    border: 1px solid rgba(105, 169, 203, 0.35);
    border-radius: 999px;
    padding: 8px 14px;
    width: fit-content;
    max-width: calc(100% - 28px);
    backdrop-filter: blur(10px);
  }

  .status-badge {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    border-radius: 999px;
    padding: 4px 10px;
    border: 1px solid transparent;
  }

  .status-badge.idle {
    color: var(--idle);
    border-color: rgba(145, 170, 198, 0.4);
    background: rgba(99, 124, 154, 0.2);
  }

  .status-badge.signing {
    color: #062b2f;
    border-color: rgba(29, 196, 188, 0.5);
    background: linear-gradient(135deg, var(--teal), #62ece1);
  }

  .status-badge.done {
    color: #032915;
    border-color: rgba(88, 226, 164, 0.5);
    background: linear-gradient(135deg, #52e5a7, #8af4c5);
  }

  .hud-divider {
    width: 1px;
    height: 18px;
    background: rgba(120, 176, 208, 0.42);
  }

  .hud-word {
    color: var(--text-strong);
    font-weight: 700;
    letter-spacing: 0.02em;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .avatar-panel {
    position: absolute;
    top: 64px;
    right: 12px;
    bottom: 84px;
    left: 12px;
    padding: 0;
  }

  .avatar-panel > table {
    width: 100%;
    height: 100% !important;
  }

  .avatar-panel tr > td:first-child:nth-last-child(n+3),
  .avatar-panel tr > td:nth-child(2):nth-last-child(n+2) {
    width: 0 !important;
    min-width: 0 !important;
    max-width: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    overflow: hidden !important;
  }

  .avatar-panel tr > td:last-child:nth-child(n+3) {
    width: 100% !important;
  }

  .avatar-panel .divCtrlPanel {
    display: none !important;
  }

  .avatar-panel .divAv.av0 {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .avatar-panel canvas {
    width: 100% !important;
    height: 100% !important;
    border-radius: 16px;
    box-shadow: 0 16px 36px rgba(0, 6, 20, 0.48);
    background: radial-gradient(circle at 50% 30%, rgba(24, 67, 130, 0.4), rgba(6, 16, 34, 0.72));
  }

  .caption-chip {
    position: absolute;
    left: 50%;
    bottom: 92px;
    transform: translate(-50%, 30px);
    opacity: 0;
    transition: transform 0.35s ease, opacity 0.35s ease;
    z-index: 4;
    background: rgba(8, 27, 54, 0.9);
    color: #d7fbff;
    border: 1px solid rgba(71, 183, 203, 0.55);
    border-radius: 999px;
    padding: 7px 14px;
    font-weight: 700;
    letter-spacing: 0.03em;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.4);
    min-height: 36px;
    min-width: 120px;
    text-align: center;
  }

  .caption-chip.show {
    opacity: 1;
    transform: translate(-50%, 0);
  }

  .playback-dock {
    position: absolute;
    left: 14px;
    right: 14px;
    bottom: 14px;
    z-index: 4;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(7, 19, 42, 0.82);
    border: 1px solid rgba(102, 161, 193, 0.35);
    border-radius: 14px;
    padding: 10px;
    backdrop-filter: blur(10px);
  }

  .dock-btn {
    border: 1px solid rgba(109, 167, 199, 0.35);
    background: rgba(10, 34, 67, 0.84);
    color: #d2edf8;
    border-radius: 10px;
    padding: 8px 12px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-weight: 700;
    transition: transform 0.2s ease, border-color 0.2s ease;
  }

  .dock-btn:hover {
    transform: translateY(-1px);
    border-color: rgba(41, 210, 197, 0.65);
  }

  .dock-btn.loop-on {
    background: rgba(22, 86, 89, 0.7);
    border-color: rgba(50, 215, 200, 0.75);
    color: #dffef8;
  }

  .speed-control {
    margin: 0;
    flex: 1;
    min-width: 180px;
    border: 1px solid rgba(105, 159, 189, 0.35);
    border-radius: 10px;
    padding: 7px 10px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(9, 30, 58, 0.82);
    color: #cde8f4;
  }

  .speed-control input[type="range"] {
    flex: 1;
    accent-color: var(--teal);
  }

  #speedValue {
    min-width: 42px;
    text-align: right;
    font-weight: 700;
    color: #bff6f0;
  }

  .debug-toggle-btn {
    position: fixed;
    right: 14px;
    bottom: 14px;
    z-index: 12;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: 1px solid rgba(105, 165, 198, 0.5);
    background: rgba(7, 20, 45, 0.9);
    color: #cff2ff;
    box-shadow: 0 14px 26px rgba(1, 8, 22, 0.42);
  }

  .debug-drawer {
    position: fixed;
    left: 10px;
    right: 10px;
    bottom: 10px;
    z-index: 11;
    border-radius: 14px;
    border: 1px solid rgba(96, 157, 189, 0.42);
    background: rgba(7, 20, 46, 0.94);
    box-shadow: 0 20px 45px rgba(1, 7, 20, 0.6);
    transform: translateY(calc(100% + 24px));
    transition: transform 0.3s ease;
    backdrop-filter: blur(14px);
    overflow: hidden;
  }

  .debug-drawer.open {
    transform: translateY(0);
  }

  .debug-drawer-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 12px;
    border-bottom: 1px solid rgba(93, 145, 174, 0.35);
  }

  .debug-actions {
    display: inline-flex;
    gap: 6px;
  }

  .mini-btn {
    border: 1px solid rgba(102, 157, 186, 0.45);
    background: rgba(16, 39, 74, 0.86);
    color: #d0e9f8;
    border-radius: 8px;
    font-size: 12px;
    padding: 5px 8px;
  }

  #debugger {
    max-height: 200px;
    overflow-y: auto;
    padding: 12px;
    font-size: 12px;
    line-height: 1.4;
    color: #c2ebf8;
    background: rgba(4, 15, 35, 0.78);
  }

  #debugger::-webkit-scrollbar {
    width: 7px;
  }

  #debugger::-webkit-scrollbar-thumb {
    background: rgba(86, 150, 186, 0.6);
    border-radius: 999px;
  }

  @media (max-width: 1100px) {
    .dashboard-grid {
      grid-template-columns: 1fr;
    }

    .input-card {
      position: relative;
      top: 0;
      max-height: none;
    }

    .avatar-card {
      height: 70vh;
      min-height: 420px;
    }
  }

  @media (max-width: 700px) {
    .dashboard-shell {
      padding: 10px;
    }

    .panel-head h1 {
      font-size: 24px;
    }

    .action-toolbar {
      flex-wrap: wrap;
    }

    .action-btn {
      flex: 1;
      min-width: 96px;
    }

    .playback-dock {
      flex-wrap: wrap;
    }

    .speed-control {
      min-width: 0;
      width: 100%;
      order: 3;
    }
  }
</style>
<script type="text/javascript">
/*
  TUavatarLoaded : Global variable to tell if avatar is loaded or not

  This will be set to TRUE in allcsa.js after the avatar
  would have loaded successfully
*/
var TUavatarLoaded = false;

// Force CWASA to use local project assets instead of remote vhg.cmp.uea.ac.uk resources.
var initCfg = {
  jasBase: "avatar_files/",
  animgenServer: null,
  avSettings: {
    avList: "avsfull",
    initAv: "marc"
  }
};

/*
  avatarbusy : Binary lock variable to be checked before
  giving control to next word to be played  
*/
var avatarbusy = false;

/*
  weblog function to write into the debugger area of the
  avatar
*/
function weblog(line)
{
    weblogid = document.getElementById("debugger");
    weblogid.innerHTML=line+"<br>"+weblogid.innerHTML;
}
</script>
</head>
<body onload="CWASA.init(initCfg);">
<div id="loading" class="loading-screen">
  <div class="loading-pill"><i class="fa fa-spinner fa-spin"></i> Loading ISL dashboard...</div>
</div>

<div id="avatar_wrapper" class="dashboard-shell" style="display:none;">
  <div class="dashboard-grid">
    <aside class="left-column">
      <div id="leftSide" class="glass-card input-card" style="display:none;">
        <div class="panel-head">
          <h1>ISL Translator</h1>
          <p>Speak or type a sentence to animate the signing sequence in real time.</p>
        </div>

        <div class="language-toggle" role="tablist" aria-label="Input language">
          <button type="button" id="langEnglish" class="lang-pill active">English</button>
          <button type="button" id="langHindi" class="lang-pill">Hindi</button>
        </div>

        <div id="paneEnglish" class="lang-pane">
          <label for="engtext">English Input</label>
          <textarea id="engtext" class="translator-textarea" placeholder="Type text to convert to Indian Sign Language..."><?php
          if(isset($_GET['mode']) && isset($_GET['gloss'])) {
            echo htmlspecialchars($_GET['gloss'], ENT_QUOTES);
          }
          ?></textarea>
        </div>

        <div id="paneHindi" class="lang-pane" style="display:none;">
          <label for="transliterateTextarea">Hindi Input</label>
          <textarea id="transliterateTextarea" name="transliterateTextarea" class="translator-textarea" placeholder="Hindi text input..."></textarea>
          <textarea id="hinditext" style="display:none;"></textarea>
        </div>

        <div class="input-stats">
          <span id="lineCount">1 line</span>
          <span id="charCount">0 chars</span>
        </div>

        <div class="action-toolbar">
          <button type="button" id="playeng" class="action-btn action-primary"><i class="fa fa-play"></i><span>Play</span></button>
          <button type="button" id="btnSpeakEng" class="action-btn action-secondary"><i class="fa fa-microphone"></i><span>Speak</span></button>
          <button type="button" id="btnClearEng" class="action-btn action-ghost"><i class="fa fa-eraser"></i><span>Clear</span></button>
        </div>

        <div id="speechSupportHint" class="speech-hint" style="display:none;"></div>

        <div class="tokenizer-wrap">
          <div class="tokenizer-title">Signing Sequence</div>
          <div id="tokenizerChips" class="tokenizer-chips">
            <span class="token-chip placeholder">No tokens yet</span>
          </div>
        </div>
      </div>
    </aside>

    <section class="right-column">
      <div class="glass-card avatar-card">
        <div class="avatar-hud">
          <span id="liveStatusBadge" class="status-badge idle">IDLE</span>
          <span class="hud-divider"></span>
          <span id="hudCurrentWord" class="hud-word">Waiting...</span>
        </div>

        <div class="CWASAPanel av0 avatar-panel" align="center">
          <div class="divAv av0">
            <canvas class="canvasAv av0" ondragstart="return false" width="374" height="403"></canvas>
          </div>
        </div>

        <div id="currentWord" class="caption-chip"></div>

        <div class="playback-dock">
          <button type="button" id="btnPlaybackPause" class="dock-btn">
            <i class="fa fa-pause"></i>
            <span class="btn-label">Pause</span>
          </button>

          <label class="speed-control" for="speedSlider">
            <i class="fa fa-tachometer"></i>
            <input type="range" id="speedSlider" min="0.5" max="2" step="0.1" value="1">
            <span id="speedValue">1.0x</span>
          </label>

          <button type="button" id="btnLoopToggle" class="dock-btn">
            <i class="fa fa-refresh"></i>
            <span>Loop Off</span>
          </button>
        </div>
      </div>
    </section>
  </div>
</div>

<button type="button" id="debugDrawerToggle" class="debug-toggle-btn" title="Toggle debugger">
  <i class="fa fa-terminal"></i>
</button>

<div id="debugDrawer" class="debug-drawer">
  <div class="debug-drawer-head">
    <strong>Debugger</strong>
    <div class="debug-actions">
      <button type="button" id="clrDebugger" class="mini-btn">Clear</button>
      <button type="button" id="debugDrawerClose" class="mini-btn">Close</button>
    </div>
  </div>
  <div id="debugger"></div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="js/hindiconvert.js"></script>
<script>
var SigmlData = [];
var lookup = {};
var speechRecognition = null;
var speechListening = false;
var activeLanguage = "english";
var playbackQueue = [];
var playbackTimer = null;
var playbackPaused = false;
var playbackLoop = false;
var playbackSpeed = 1;
var lastQueuedInput = "";
var lastQueuedLanguage = "english";
var tokenizerDebounce = null;
var tokenizerXHR = null;
var captionTypeTimer = null;

var helloSigml = '<sigml><hns_sign gloss="hello"><hamnosys_nonmanual><hnm_mouthpicture picture="hVlU"/></hamnosys_nonmanual><hamnosys_manual><hamflathand/><hamthumboutmod/><hambetween/><hamfinger2345/><hamextfingeru/><hampalmd/><hamshouldertop/><hamlrat/><hamarmextended/><hamswinging/><hamrepeatfromstart/></hamnosys_manual></hns_sign></sigml>';

function escapeHtml(value)
{
  return $("<div>").text(value == null ? "" : value).html();
}

function setLiveStatus(status)
{
  if(["IDLE", "SIGNING", "DONE"].indexOf(status) === -1) {
    status = "IDLE";
  }

  var badge = $("#liveStatusBadge");
  badge.removeClass("idle signing done");
  badge.text(status);

  if(status === "SIGNING") {
    badge.addClass("signing");
  } else if(status === "DONE") {
    badge.addClass("done");
  } else {
    badge.addClass("idle");
  }
}

function setSpeechButtonState(listening)
{
  speechListening = listening;
  if(listening) {
    $("#btnSpeakEng").html('<i class="fa fa-microphone"></i><span>Listening</span>');
  } else {
    $("#btnSpeakEng").html('<i class="fa fa-microphone"></i><span>Speak</span>');
  }
}

function showSpeechHint(msg)
{
  $("#speechSupportHint").text(msg).show();
}

function clearSpeechHint()
{
  $("#speechSupportHint").text("").hide();
}

async function ensureMicrophonePermission()
{
  if(!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia)) {
    return true;
  }

  try {
    var stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    stream.getTracks().forEach(function(track) {
      track.stop();
    });
    return true;
  } catch(e) {
    return false;
  }
}

function initSpeechRecognition()
{
  var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

  if(!SpeechRecognition) {
    $("#btnSpeakEng").prop("disabled", true);
    showSpeechHint("Speech input is not supported in this browser. Use Chrome or Edge.");
    return;
  }

  clearSpeechHint();

  speechRecognition = new SpeechRecognition();
  speechRecognition.lang = "en-IN";
  speechRecognition.interimResults = false;
  speechRecognition.continuous = false;
  speechRecognition.maxAlternatives = 1;

  speechRecognition.onstart = function() {
    setSpeechButtonState(true);
    weblog("Listening for speech input...");
  };

  speechRecognition.onresult = function(event) {
    if(!event.results || !event.results[0] || !event.results[0][0]) {
      weblog("<span style='color:red;'>Speech not recognized. Please try again.</span>");
      return;
    }

    var transcript = event.results[0][0].transcript;
    transcript = transcript.trim();

    if(transcript.length === 0) {
      weblog("<span style='color:red;'>Speech not recognized. Please try again.</span>");
      return;
    }

    setLanguage("english");
    $("#engtext").val(transcript);
    updateInputStats();
    updateEnglishTokenizerDebounced();
    weblog("Recognized speech: " + transcript);
    playEnglishInput(transcript);
  };

  speechRecognition.onerror = function(event) {
    var msg = event.error || "unknown";

    if(msg === "not-allowed" || msg === "service-not-allowed") {
      showSpeechHint("Microphone access is blocked. Allow microphone in browser site settings (lock icon), then reload and try again.");
      weblog("<span style='color:red;'>Speech input error: microphone permission denied.</span>");
      return;
    }

    if(msg === "audio-capture") {
      showSpeechHint("No microphone was detected. Connect or enable a microphone and try again.");
    }

    weblog("<span style='color:red;'>Speech input error: " + msg + "</span>");
  };

  speechRecognition.onend = function() {
    setSpeechButtonState(false);
  };
}

function setCaption(text)
{
  var chip = $("#currentWord");

  if(captionTypeTimer) {
    clearInterval(captionTypeTimer);
    captionTypeTimer = null;
  }

  if(!text) {
    chip.removeClass("show").text("");
    return;
  }

  var word = text.toString();
  chip.text("");
  chip.addClass("show");

  var idx = 0;
  captionTypeTimer = setInterval(function() {
    chip.text(word.substring(0, idx + 1));
    idx++;
    if(idx >= word.length) {
      clearInterval(captionTypeTimer);
      captionTypeTimer = null;
    }
  }, 34);
}

function renderTokenizer(tokens)
{
  var wrap = $("#tokenizerChips");
  wrap.html("");

  if(!tokens || tokens.length === 0) {
    wrap.append('<span class="token-chip placeholder">No tokens yet</span>');
    return;
  }

  for(var i = 0; i < tokens.length; i++) {
    var token = (tokens[i] || "").toString();
    wrap.append('<span class="token-chip"><span class="token-index">' + (i + 1) + '</span>' + escapeHtml(token) + '</span>');
  }
}

function updateInputStats()
{
  var sourceText = activeLanguage === "english" ? $("#engtext").val() : $("#transliterateTextarea").val();
  sourceText = sourceText || "";

  var lineCount = sourceText.length === 0 ? 1 : sourceText.split(/\r\n|\r|\n/).length;
  $("#lineCount").text(lineCount + (lineCount === 1 ? " line" : " lines"));
  $("#charCount").text(sourceText.length + " chars");
}

function requestEnglishTokens(inputText, onDone)
{
  if(tokenizerXHR && tokenizerXHR.readyState !== 4) {
    tokenizerXHR.abort();
  }

  tokenizerXHR = $.getJSON("engstemmer/engstem.php?l=" + encodeURIComponent(inputText), function(data) {
    var tokens = Array.isArray(data) ? data : [];
    onDone(tokens);
  }).fail(function() {
    var fallbackTokens = inputText.toLowerCase().match(/[a-z0-9]+/g) || [];
    onDone(fallbackTokens);
  });
}

function updateEnglishTokenizerDebounced()
{
  var input = $("#engtext").val().trim().replace(/\r?\n/g, " ").toLocaleLowerCase();

  if(input.length === 0) {
    renderTokenizer([]);
    return;
  }

  if(tokenizerDebounce) {
    clearTimeout(tokenizerDebounce);
  }

  tokenizerDebounce = setTimeout(function() {
    requestEnglishTokens(input, function(tokens) {
      renderTokenizer(tokens);
    });
  }, 260);
}

function updateHindiTokenizer()
{
  var input = $("#transliterateTextarea").val().trim();
  if(input.length === 0) {
    renderTokenizer([]);
    return;
  }

  var tokens = input.match(/[\u0900-\u097F]+|[a-z0-9]+/gi) || [];
  renderTokenizer(tokens);
}

function setLanguage(lang)
{
  activeLanguage = lang === "hindi" ? "hindi" : "english";

  $(".lang-pill").removeClass("active");
  if(activeLanguage === "english") {
    $("#langEnglish").addClass("active");
    $("#paneEnglish").show();
    $("#paneHindi").hide();

    if(speechRecognition) {
      $("#btnSpeakEng").prop("disabled", false);
      clearSpeechHint();
    }
    updateEnglishTokenizerDebounced();
  } else {
    $("#langHindi").addClass("active");
    $("#paneEnglish").hide();
    $("#paneHindi").show();
    $("#btnSpeakEng").prop("disabled", true);
    showSpeechHint("Speech input currently runs in English mode. Switch to English to use Speak.");
    updateHindiTokenizer();
  }

  updateInputStats();
}

function toggleDebugDrawer(forceOpen)
{
  var drawer = $("#debugDrawer");
  var shouldOpen = typeof forceOpen === "boolean" ? forceOpen : !drawer.hasClass("open");

  if(shouldOpen) {
    drawer.addClass("open");
  } else {
    drawer.removeClass("open");
  }
}

function updatePlaybackButton()
{
  var btn = $("#btnPlaybackPause");
  if(playbackPaused) {
    btn.find("i").removeClass("fa-pause").addClass("fa-play");
    btn.find(".btn-label").text("Resume");
  } else {
    btn.find("i").removeClass("fa-play").addClass("fa-pause");
    btn.find(".btn-label").text("Pause");
  }
}

function getPlaybackDelay()
{
  return Math.max(130, Math.round(520 / playbackSpeed));
}

function clearPlaybackTimer()
{
  if(playbackTimer) {
    clearTimeout(playbackTimer);
    playbackTimer = null;
  }
}

function schedulePlaybackTick()
{
  clearPlaybackTimer();
  playbackTimer = setTimeout(runPlaybackTick, getPlaybackDelay());
}

function handleMissingToken(token)
{
  if(token.length > 1) {
    for(var i = token.length - 1; i >= 0; i--) {
      var c = token[i];
      if(/[a-z0-9]/i.test(c)) {
        playbackQueue.unshift(c);
      }
    }
  }
}

function startPlaybackSequence(tokens, inputText, language)
{
  playbackQueue = Array.isArray(tokens) ? tokens.slice(0) : [];
  lastQueuedInput = inputText || "";
  lastQueuedLanguage = language || "english";
  playbackPaused = false;
  updatePlaybackButton();

  if(playbackQueue.length === 0) {
    setLiveStatus("IDLE");
    return;
  }

  setLiveStatus("SIGNING");
  schedulePlaybackTick();
}

function runPlaybackTick()
{
  if(playbackPaused) {
    schedulePlaybackTick();
    return;
  }

  if(playbackQueue.length === 0) {
    setLiveStatus("DONE");

    if(playbackLoop && lastQueuedInput.length > 0 && lastQueuedLanguage === "english") {
      setTimeout(function() {
        playEnglishInput(lastQueuedInput);
      }, 450);
    }
    return;
  }

  if(avatarbusy) {
    var errtext = $(".statusExtra").val() || "";
    if(errtext.indexOf("invalid") !== -1) {
      weblog("<span style='color:red;'>Error: " + errtext + "</span>");
      avatarbusy = false;
    }
    schedulePlaybackTick();
    return;
  }

  var word2play = playbackQueue.shift();
  var key2play = (word2play || "").toString().trim().toLowerCase();
  weblog("Playing sign :" + word2play);

  var data2play = lookup[key2play];

  if(data2play == null) {
    weblog("<span style='color:red;'>SiGML not available for word : " + word2play + "</span>");
    avatarbusy = false;
    handleMissingToken(key2play);
    schedulePlaybackTick();
    return;
  }

  avatarbusy = true;
  $("#hudCurrentWord").text(word2play);
  setCaption(word2play);
  $(".txtaSiGMLText").val(data2play);
  $(".bttnPlaySiGMLText").click();
  setLiveStatus("SIGNING");
  schedulePlaybackTick();
}

function playEnglishInput(explicitText)
{
  var input = typeof explicitText === "string" ? explicitText : $("#engtext").val();
  input = (input || "").trim().replace(/\r?\n/g, " ");
  if(input.length === 0) {
    return;
  }

  var normalized = input.toLocaleLowerCase();
  requestEnglishTokens(normalized, function(tokens) {
    $("#debugger").text("Play sequence " + JSON.stringify(tokens));
    renderTokenizer(tokens);
    startPlaybackSequence(tokens, normalized, "english");
  });
}

function playHindiInput()
{
  var input = $("#transliterateTextarea").val().trim().replace(/\r?\n/g, " ");
  if(input.length === 0) {
    return;
  }

  $.getJSON("hindiparser/hparse.php?l=" + encodeURIComponent(input), function(data) {
    var tokens = Array.isArray(data) ? data : [];
    $("#debugger").text("Play sequence " + JSON.stringify(tokens));
    renderTokenizer(tokens);
    setLiveStatus("DONE");
  });
}

function playsign(line)
{
  setLanguage("english");
  $("#engtext").val(line);
  updateInputStats();
  updateEnglishTokenizerDebounced();
  playEnglishInput(line);
}

$(document).ready(function() {
  initSpeechRecognition();
  setLiveStatus("IDLE");
  updatePlaybackButton();
  $("#speedValue").text(playbackSpeed.toFixed(1) + "x");

  $("#langEnglish").on("click", function() {
    setLanguage("english");
  });

  $("#langHindi").on("click", function() {
    setLanguage("hindi");
  });

  $("#engtext").on("input", function() {
    if(activeLanguage === "english") {
      updateEnglishTokenizerDebounced();
    }
    updateInputStats();
  });

  $("#transliterateTextarea").on("input", function() {
    if(activeLanguage === "hindi") {
      updateHindiTokenizer();
    }
    updateInputStats();
  });

  $("#btnClearEng").on("click", function() {
    if(activeLanguage === "english") {
      $("#engtext").val("");
      updateEnglishTokenizerDebounced();
    } else {
      $("#transliterateTextarea").val("");
      updateHindiTokenizer();
    }

    setCaption("");
    updateInputStats();
    setLiveStatus("IDLE");
  });

  $("#btnSpeakEng").on("click", async function() {
    if(!speechRecognition) {
      return;
    }

    if(activeLanguage !== "english") {
      setLanguage("english");
    }

    if(speechListening) {
      speechRecognition.stop();
      return;
    }

    clearSpeechHint();
    var micAllowed = await ensureMicrophonePermission();
    if(!micAllowed) {
      showSpeechHint("Microphone access is blocked. Allow microphone in browser site settings (lock icon), then click Speak again.");
      weblog("<span style='color:red;'>Speech input error: microphone permission denied.</span>");
      return;
    }

    try {
      speechRecognition.start();
    } catch(e) {
      weblog("<span style='color:red;'>Speech input could not start. Please allow microphone access.</span>");
    }
  });

  $("#playeng").on("click", function() {
    if(activeLanguage === "english") {
      playEnglishInput();
    } else {
      playHindiInput();
    }
  });

  $("#btnPlaybackPause").on("click", function() {
    if(playbackQueue.length === 0 && !avatarbusy) {
      if(activeLanguage === "english") {
        playEnglishInput();
      }
      return;
    }

    playbackPaused = !playbackPaused;
    updatePlaybackButton();

    if(playbackPaused) {
      setLiveStatus("IDLE");
    } else {
      setLiveStatus("SIGNING");
      schedulePlaybackTick();
    }
  });

  $("#speedSlider").on("input change", function() {
    playbackSpeed = parseFloat($(this).val() || "1");
    $("#speedValue").text(playbackSpeed.toFixed(1) + "x");
  });

  $("#btnLoopToggle").on("click", function() {
    playbackLoop = !playbackLoop;
    $(this).toggleClass("loop-on", playbackLoop);
    $(this).find("span").text(playbackLoop ? "Loop On" : "Loop Off");
  });

  $("#debugDrawerToggle").on("click", function() {
    toggleDebugDrawer();
  });

  $("#debugDrawerClose").on("click", function() {
    toggleDebugDrawer(false);
  });

  $("#clrDebugger").on("click", function() {
    $("#debugger").html("");
  });

  var loadingTout = setInterval(function() {
    if(TUavatarLoaded) {
      clearInterval(loadingTout);
      $("#loading").hide();
      $("#avatar_wrapper").show();
      $("#leftSide").fadeIn(200);
      $(".divCtrlPanel").hide();

      $("#hudCurrentWord").text("hello");
      setCaption("Hello");
      setLiveStatus("SIGNING");
      $(".txtaSiGMLText").val(helloSigml);
      $(".bttnPlaySiGMLText").click();

      setTimeout(function() {
        setLiveStatus("DONE");
        setTimeout(function() {
          setLiveStatus("IDLE");
          $("#hudCurrentWord").text("Waiting...");
          setCaption("");
        }, 1000);
      }, 1800);
    }
  }, 1200);

  $.getJSON("SignFiles/signdump.php", function(data) {
    SigmlData = data || [];
    for(var i = 0, len = SigmlData.length; i < len; i++) {
      var key = (SigmlData[i].w || "").toString();
      lookup[key] = SigmlData[i].s;
      lookup[key.toLowerCase()] = SigmlData[i].s;
    }
  });

  setLanguage("english");
  updateInputStats();
  renderTokenizer([]);
});
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-113307373-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-113307373-1');
</script>

</body></html>