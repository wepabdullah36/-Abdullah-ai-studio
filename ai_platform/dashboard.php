<?php
require_once 'config/db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: request-otp.php');
    exit();
}
include_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Abdullah AI Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="Abdullah-AI-logo.png">
    <meta name="google-site-verification" content="-DGJ1fy9QWcjzoeVPBWtQME70lU8eGFRFBHJWgLYp60" />
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0a0a0f;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

        .glass {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .tool-btn {
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            position: relative;
            overflow: hidden;
        }
        .tool-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.3);
        }
        .tool-btn.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            box-shadow: 0 5px 20px rgba(102,126,234,0.5);
        }

        .slider-container input[type="range"] {
            -webkit-appearance: none;
            width: 100%; height: 4px;
            background: rgba(255,255,255,0.1);
            border-radius: 5px; outline: none;
        }
        .slider-container input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 16px; height: 16px;
            background: linear-gradient(135deg,#667eea,#764ba2);
            border-radius: 50%; cursor: pointer;
            box-shadow: 0 0 10px rgba(102,126,234,0.5);
        }

        .canvas-area {
            background-image:
                linear-gradient(45deg,#1a1a2e 25%,transparent 25%),
                linear-gradient(-45deg,#1a1a2e 25%,transparent 25%),
                linear-gradient(45deg,transparent 75%,#1a1a2e 75%),
                linear-gradient(-45deg,transparent 75%,#1a1a2e 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
            background-color: #0f0f1a;
        }

        .filter-chip { transition: all 0.3s; cursor: pointer; }
        .filter-chip:hover { transform: scale(1.05); }
        .filter-chip.active {
            background: linear-gradient(135deg,#667eea,#764ba2);
            border-color: transparent;
        }

        .loading-spinner {
            border: 3px solid rgba(255,255,255,0.1);
            border-top: 3px solid #667eea;
            border-radius: 50%; width: 40px; height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0%{transform:rotate(0deg)} 100%{transform:rotate(360deg)} }

        .tab-content { display: none; animation: fadeIn 0.3s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(10px); }
            to { opacity:1; transform:translateY(0); }
        }

        .drop-zone {
            border: 2px dashed rgba(102,126,234,0.5);
            transition: all 0.3s;
        }
        .drop-zone.dragover {
            border-color: #667eea;
            background: rgba(102,126,234,0.1);
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: rgba(102,126,234,0.5); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #667eea; }

        .btn-primary {
            background: linear-gradient(135deg,#667eea,#764ba2);
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.4);
        }

        /* ── TOOL PANEL DRAWER (mobile) ── */
        #toolPanel {
            transition: max-height 0.35s cubic-bezier(0.4,0,0.2,1), opacity 0.3s;
            overflow: hidden;
        }

        /* ── BOTTOM NAV (mobile only) ── */
        #bottomNav {
            display: none;
        }

        /* canvas wrapper keeps transform-origin centered */
        #canvasWrapper {
            display: inline-block;
            transform-origin: top center;
        }

        /* ════════════════════════════════
           RESPONSIVE BREAKPOINTS
        ════════════════════════════════ */

        /* ── Tablet + Desktop (≥769px) ── */
        @media (min-width: 769px) {
            #appBody   { display: flex; flex-direction: row; flex: 1; overflow: hidden; }
            #iconBar   { display: flex; flex-direction: column; width: 64px; align-items: center;
                         padding: 16px 0; gap: 8px; flex-shrink: 0; overflow-y: auto; }
            #toolPanel { display: block !important; max-height: none !important; opacity: 1 !important;
                         width: 288px; flex-shrink: 0; overflow-y: auto; }
            #togglePanelBtn { display: none; }
            #canvasSection { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        }

        /* ── Mobile (≤768px) ── */
        @media (max-width: 768px) {
            /* Header compact */
            header { flex-wrap: wrap; gap: 8px; padding: 10px 12px; }
            header .header-title p { display: none; } /* hide subtitle */
            header .header-actions .btn-primary span { display: none; } /* icon only on very small */

            /* Body stacks vertically */
            #appBody { display: flex; flex-direction: column; flex: 1; overflow: hidden; }

            /* Icon bar becomes horizontal scroll strip */
            #iconBar {
                display: flex; flex-direction: row;
                width: 100%; height: auto;
                padding: 8px 12px; gap: 8px;
                overflow-x: auto; overflow-y: hidden;
                border-right: none;
                border-bottom: 1px solid rgba(255,255,255,0.1);
                flex-shrink: 0;
                justify-content: flex-start;
            }
            #iconBar .spacer { display: none; }

            /* Panel toggle button visible */
            #togglePanelBtn { display: flex; }

            /* Tool panel collapsible */
            #toolPanel {
                width: 100%;
                max-height: 0;
                opacity: 0;
                border-right: none;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            #toolPanel.open {
                max-height: 340px;
                opacity: 1;
                overflow-y: auto;
            }

            /* Canvas section fills rest */
            #canvasSection { flex: 1; display: flex; flex-direction: column; overflow: hidden; min-height: 0; }

            .canvas-area {
                flex: 1;
                overflow: auto;
                padding: 8px;
                align-items: flex-start;
                justify-content: center;
            }

            #canvasContainer {
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: flex-start;
            }

            #canvas {
                max-width: 100% !important;
                height: auto !important;
            }

            /* Bottom bar compact */
            #bottomBar { padding: 6px 10px; }
            #imageInfo { font-size: 11px; }

            /* Filters grid 3 cols on mobile */
            #tab-filters .filter-grid { grid-template-columns: repeat(3, 1fr); }
        }

        /* ── Small phones (≤480px) ── */
        @media (max-width: 480px) {
            .tool-btn { width: 42px !important; height: 42px !important; font-size: 14px; }
            header h1 { font-size: 15px; }
            #tab-filters .filter-grid { grid-template-columns: repeat(2, 1fr); }
            .header-actions .btn-label { display: none; }
        }

        /* ── Very small (≤360px) ── */
        @media (max-width: 360px) {
            .tool-btn { width: 38px !important; height: 38px !important; font-size: 13px; }
            header h1 { font-size: 13px; }
        }
    </style>
</head>
<body class="flex flex-col" style="height:100dvh; height:100vh;">

    <!-- ══ HEADER ══ -->
    <header class="glass border-b border-white/10 px-4 py-3 flex items-center justify-between z-10 flex-shrink-0">
        <div class="flex items-center gap-3 header-title">
            <div class="w-10 h-10 rounded-xl gradient-bg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-wand-magic-sparkles text-white"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent whitespace-nowrap">Abdullah AI Studio</h1>
                <p class="text-xs text-gray-400">AI-Powered Image Editor</p>
            </div>
        </div>

        <div class="flex items-center gap-1 sm:gap-2 header-actions flex-shrink-0">
            <button onclick="undo()" class="tool-btn p-2 rounded-lg bg-white/5 hover:bg-white/10 w-9 h-9 flex items-center justify-center" title="Undo (Ctrl+Z)">
                <i class="fas fa-undo text-sm"></i>
            </button>
            <button onclick="redo()" class="tool-btn p-2 rounded-lg bg-white/5 hover:bg-white/10 w-9 h-9 flex items-center justify-center" title="Redo (Ctrl+Y)">
                <i class="fas fa-redo text-sm"></i>
            </button>
            <button onclick="resetImage()" class="tool-btn p-2 rounded-lg bg-white/5 hover:bg-white/10 w-9 h-9 flex items-center justify-center" title="Reset">
                <i class="fas fa-rotate-left text-sm"></i>
            </button>
            <div class="w-px h-6 bg-white/10 mx-1 hidden sm:block"></div>
            <button onclick="downloadImage()" class="btn-primary px-3 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
                <i class="fas fa-download"></i>
                <span class="btn-label hidden sm:inline">Download</span>
            </button>
        </div>
    </header>

    <!-- ══ APP BODY ══ -->
    <div id="appBody" style="flex:1; min-height:0;">

        <!-- Left Icon Bar -->
        <aside id="iconBar" class="glass border-r border-white/10 flex-shrink-0">
            <button onclick="setActiveTool('home')" class="tool-btn active w-12 h-12 rounded-xl flex items-center justify-center" data-tool="home" title="Home">
                <i class="fas fa-home"></i>
            </button>
            <button onclick="setActiveTool('adjust')" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center" data-tool="adjust" title="Adjust">
                <i class="fas fa-sliders"></i>
            </button>
            <button onclick="setActiveTool('filters')" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center" data-tool="filters" title="Filters">
                <i class="fas fa-magic"></i>
            </button>
            <button onclick="setActiveTool('crop')" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center" data-tool="crop" title="Crop & Rotate">
                <i class="fas fa-crop-simple"></i>
            </button>
            <button onclick="setActiveTool('text')" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center" data-tool="text" title="Add Text">
                <i class="fas fa-font"></i>
            </button>
            <button onclick="setActiveTool('draw')" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center" data-tool="draw" title="Draw">
                <i class="fas fa-pen"></i>
            </button>
            <button onclick="setActiveTool('ai')" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center" data-tool="ai" title="AI Tools">
                <i class="fas fa-robot"></i>
            </button>
            <!-- Panel toggle (mobile only) -->
            <button id="togglePanelBtn" onclick="togglePanel()" class="tool-btn w-12 h-12 rounded-xl flex items-center justify-center bg-white/5 hover:bg-white/10" title="Toggle Panel">
                <i class="fas fa-bars"></i>
            </button>
            <div class="spacer flex-1"></div>
            <button onclick="document.getElementById('fileInput').click()" class="tool-btn w-12 h-12 rounded-xl bg-white/5 hover:bg-white/10 flex items-center justify-center" title="Upload">
                <i class="fas fa-cloud-arrow-up"></i>
            </button>
        </aside>

        <!-- Tool Panel -->
        <aside id="toolPanel" class="glass border-r border-white/10 p-4">

            <!-- HOME -->
            <div id="tab-home" class="tab-content active">
                <h2 class="text-lg font-bold mb-3">Welcome 👋</h2>
                <p class="text-sm text-gray-400 mb-4">Upload an image to start editing</p>

                <div id="dropZone" class="drop-zone rounded-2xl p-5 text-center cursor-pointer mb-4" onclick="document.getElementById('fileInput').click()">
                    <i class="fas fa-cloud-arrow-up text-3xl text-purple-400 mb-2"></i>
                    <p class="font-semibold text-sm mb-1">Drop image here</p>
                    <p class="text-xs text-gray-400">or click to browse</p>
                    <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP</p>
                </div>

                <div class="glass rounded-xl p-3 mb-3">
                    <p class="text-xs text-gray-400 mb-2">QUICK ACTIONS</p>
                    <button onclick="document.getElementById('fileInput').click()" class="w-full text-left p-2 rounded-lg hover:bg-white/5 flex items-center gap-2 text-sm">
                        <i class="fas fa-folder-open text-purple-400 w-4"></i> Open from device
                    </button>
                    <button onclick="loadSampleImage('landscape')" class="w-full text-left p-2 rounded-lg hover:bg-white/5 flex items-center gap-2 text-sm">
                        <i class="fas fa-image text-pink-400 w-4"></i> Sample landscape
                    </button>
                    <button onclick="loadSampleImage('portrait')" class="w-full text-left p-2 rounded-lg hover:bg-white/5 flex items-center gap-2 text-sm">
                        <i class="fas fa-user text-blue-400 w-4"></i> Sample portrait
                    </button>
                </div>

                <div class="glass rounded-xl p-3">
                    <p class="text-xs text-gray-400 mb-2">KEYBOARD SHORTCUTS</p>
                    <div class="space-y-1 text-xs text-gray-300">
                        <div class="flex justify-between"><span>Upload</span><span class="text-gray-500">Ctrl+O</span></div>
                        <div class="flex justify-between"><span>Download</span><span class="text-gray-500">Ctrl+S</span></div>
                        <div class="flex justify-between"><span>Undo</span><span class="text-gray-500">Ctrl+Z</span></div>
                        <div class="flex justify-between"><span>Redo</span><span class="text-gray-500">Ctrl+Y</span></div>
                    </div>
                </div>
            </div>

            <!-- ADJUST -->
            <div id="tab-adjust" class="tab-content">
                <h2 class="text-lg font-bold mb-1">Adjustments</h2>
                <p class="text-xs text-gray-400 mb-4">Fine-tune your image</p>
                <div class="space-y-4">
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Brightness</label><span id="brightnessVal" class="text-purple-400">100%</span></div>
                        <input type="range" min="0" max="200" value="100" oninput="updateAdjust('brightness',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Contrast</label><span id="contrastVal" class="text-purple-400">100%</span></div>
                        <input type="range" min="0" max="200" value="100" oninput="updateAdjust('contrast',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Saturation</label><span id="saturationVal" class="text-purple-400">100%</span></div>
                        <input type="range" min="0" max="200" value="100" oninput="updateAdjust('saturation',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Hue Rotate</label><span id="hueVal" class="text-purple-400">0°</span></div>
                        <input id="hue" type="range" min="0" max="360" value="0" oninput="updateAdjust('hue',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Blur</label><span id="blurVal" class="text-purple-400">0px</span></div>
                        <input id="blur" type="range" min="0" max="20" value="0" oninput="updateAdjust('blur',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Sepia</label><span id="sepiaVal" class="text-purple-400">0%</span></div>
                        <input type="range" min="0" max="100" value="0" oninput="updateAdjust('sepia',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Grayscale</label><span id="grayscaleVal" class="text-purple-400">0%</span></div>
                        <input type="range" min="0" max="100" value="0" oninput="updateAdjust('grayscale',this.value)">
                    </div>
                    <div class="slider-container">
                        <div class="flex justify-between text-xs mb-1"><label>Invert</label><span id="invertVal" class="text-purple-400">0%</span></div>
                        <input type="range" min="0" max="100" value="0" oninput="updateAdjust('invert',this.value)">
                    </div>
                    <button onclick="resetAdjustments()" class="w-full p-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm">
                        <i class="fas fa-rotate-left mr-2"></i>Reset Adjustments
                    </button>
                </div>
            </div>

            <!-- FILTERS -->
            <div id="tab-filters" class="tab-content">
                <h2 class="text-lg font-bold mb-1">AI Filters</h2>
                <p class="text-xs text-gray-400 mb-4">One-click magic</p>
                <div class="filter-grid grid grid-cols-2 gap-2">
                    <div onclick="applyPreset('none')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#ccc,#999)"></div><p class="text-xs">Original</p></div>
                    <div onclick="applyPreset('vintage')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#d4a574,#8b6f47)"></div><p class="text-xs">Vintage</p></div>
                    <div onclick="applyPreset('cinematic')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#2c3e50,#e74c3c)"></div><p class="text-xs">Cinematic</p></div>
                    <div onclick="applyPreset('warm')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#ff9a8b,#ff6a88)"></div><p class="text-xs">Warm</p></div>
                    <div onclick="applyPreset('cool')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#4facfe,#00f2fe)"></div><p class="text-xs">Cool</p></div>
                    <div onclick="applyPreset('noir')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#232526,#414345)"></div><p class="text-xs">Noir</p></div>
                    <div onclick="applyPreset('vivid')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#fa709a,#fee140)"></div><p class="text-xs">Vivid</p></div>
                    <div onclick="applyPreset('dream')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#a8edea,#fed6e3)"></div><p class="text-xs">Dream</p></div>
                    <div onclick="applyPreset('dramatic')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#1a1a1a,#ff4500)"></div><p class="text-xs">Dramatic</p></div>
                    <div onclick="applyPreset('sunset')" class="filter-chip glass rounded-xl p-3 text-center"><div class="w-full h-10 rounded-lg mb-1" style="background:linear-gradient(45deg,#ff7e5f,#feb47b)"></div><p class="text-xs">Sunset</p></div>
                </div>
            </div>

            <!-- CROP -->
            <div id="tab-crop" class="tab-content">
                <h2 class="text-lg font-bold mb-1">Crop & Rotate</h2>
                <p class="text-xs text-gray-400 mb-4">Transform your image</p>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 mb-2">ROTATE</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="rotateImage(-90)" class="p-3 rounded-lg bg-white/5 hover:bg-white/10 text-sm"><i class="fas fa-rotate-left mr-1"></i> Left</button>
                            <button onclick="rotateImage(90)" class="p-3 rounded-lg bg-white/5 hover:bg-white/10 text-sm"><i class="fas fa-rotate-right mr-1"></i> Right</button>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-2">FLIP</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button onclick="flipImage('horizontal')" class="p-3 rounded-lg bg-white/5 hover:bg-white/10 text-sm"><i class="fas fa-arrows-left-right mr-1"></i> H</button>
                            <button onclick="flipImage('vertical')" class="p-3 rounded-lg bg-white/5 hover:bg-white/10 text-sm"><i class="fas fa-arrows-up-down mr-1"></i> V</button>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-2">ASPECT RATIO</p>
                        <div class="grid grid-cols-3 gap-2">
                            <button onclick="setAspect(1)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs">1:1</button>
                            <button onclick="setAspect(4/3)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs">4:3</button>
                            <button onclick="setAspect(16/9)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs">16:9</button>
                            <button onclick="setAspect(3/2)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs">3:2</button>
                            <button onclick="setAspect(9/16)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs">9:16</button>
                            <button onclick="setAspect(0)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs">Free</button>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-2">RESIZE</p>
                        <div class="flex gap-2">
                            <input type="number" id="resizeW" placeholder="W" class="flex-1 p-2 rounded-lg bg-white/5 text-sm border border-white/10 min-w-0">
                            <input type="number" id="resizeH" placeholder="H" class="flex-1 p-2 rounded-lg bg-white/5 text-sm border border-white/10 min-w-0">
                        </div>
                        <button onclick="resizeImage()" class="w-full mt-2 p-2 rounded-lg btn-primary text-sm font-semibold">Apply</button>
                    </div>
                </div>
            </div>

            <!-- TEXT -->
            <div id="tab-text" class="tab-content">
                <h2 class="text-lg font-bold mb-1">Add Text</h2>
                <p class="text-xs text-gray-400 mb-4">Add stylish text to image</p>
                <div class="space-y-3">
                    <input type="text" id="textInput" placeholder="Type your text..." class="w-full p-2 rounded-lg bg-white/5 border border-white/10 text-sm" value="Your Text">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Font Size</p>
                        <input type="range" id="fontSize" min="10" max="120" value="48" class="w-full">
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Color</p>
                        <div class="flex gap-2">
                            <input type="color" id="textColor" value="#ffffff" class="w-12 h-10 rounded cursor-pointer flex-shrink-0">
                            <input type="text" id="textColorHex" value="#FFFFFF" class="flex-1 p-2 rounded-lg bg-white/5 border border-white/10 text-sm min-w-0" onchange="document.getElementById('textColor').value=this.value">
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Font Family</p>
                        <select id="fontFamily" class="w-full p-2 rounded-lg bg-white/5 border border-white/10 text-sm">
                            <option value="Arial">Arial</option>
                            <option value="Georgia">Georgia</option>
                            <option value="Courier New">Courier New</option>
                            <option value="Times New Roman">Times New Roman</option>
                            <option value="Impact">Impact</option>
                            <option value="Comic Sans MS">Comic Sans</option>
                        </select>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Style</p>
                        <div class="grid grid-cols-3 gap-2">
                            <button onclick="setTextStyle('bold')" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm font-bold">B</button>
                            <button onclick="setTextStyle('italic')" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm italic">I</button>
                            <button onclick="setTextStyle('underline')" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm underline">U</button>
                        </div>
                    </div>
                    <button onclick="addText()" class="w-full p-2 rounded-lg btn-primary text-sm font-semibold">
                        <i class="fas fa-plus mr-1"></i> Add Text
                    </button>
                </div>
            </div>

            <!-- DRAW -->
            <div id="tab-draw" class="tab-content">
                <h2 class="text-lg font-bold mb-1">Draw</h2>
                <p class="text-xs text-gray-400 mb-4">Freehand drawing</p>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Brush Color</p>
                        <div class="flex gap-2 items-center">
                            <input type="color" id="brushColor" value="#ff0000" class="w-12 h-10 rounded cursor-pointer flex-shrink-0">
                            <div class="grid grid-cols-6 gap-1 flex-1">
                                <div onclick="setBrushColor('#ff0000')" class="h-6 rounded cursor-pointer" style="background:#ff0000"></div>
                                <div onclick="setBrushColor('#00ff00')" class="h-6 rounded cursor-pointer" style="background:#00ff00"></div>
                                <div onclick="setBrushColor('#0000ff')" class="h-6 rounded cursor-pointer" style="background:#0000ff"></div>
                                <div onclick="setBrushColor('#ffff00')" class="h-6 rounded cursor-pointer" style="background:#ffff00"></div>
                                <div onclick="setBrushColor('#ffffff')" class="h-6 rounded cursor-pointer border border-white/30" style="background:#ffffff"></div>
                                <div onclick="setBrushColor('#000000')" class="h-6 rounded cursor-pointer" style="background:#000000"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="flex justify-between text-xs mb-1">
                            <span class="text-gray-400">Brush Size</span>
                            <span id="brushSizeVal" class="text-purple-400">5px</span>
                        </p>
                        <input type="range" id="brushSize" min="1" max="50" value="5" oninput="document.getElementById('brushSizeVal').textContent=this.value+'px'">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button onclick="toggleDraw()" class="p-2 rounded-lg btn-primary text-sm font-semibold"><i class="fas fa-pen mr-1"></i> Start</button>
                        <button onclick="clearCanvas()" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm"><i class="fas fa-eraser mr-1"></i> Clear</button>
                    </div>
                </div>
            </div>

            <!-- AI -->
            <div id="tab-ai" class="tab-content">
                <h2 class="text-lg font-bold mb-1">✨ AI Tools</h2>
                <p class="text-xs text-gray-400 mb-4">Smart features</p>
                <div class="space-y-2">
                    <button onclick="aiEnhance('auto')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg gradient-bg flex items-center justify-center flex-shrink-0"><i class="fas fa-wand-magic-sparkles"></i></div>
                        <div><p class="text-sm font-semibold">Auto Enhance</p><p class="text-xs text-gray-400">AI magic in 1-click</p></div>
                    </button>
                    <button onclick="aiEnhance('bright')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-yellow-500/20 flex items-center justify-center text-yellow-400 flex-shrink-0"><i class="fas fa-sun"></i></div>
                        <div><p class="text-sm font-semibold">Bright Boost</p><p class="text-xs text-gray-400">For dark photos</p></div>
                    </button>
                    <button onclick="aiEnhance('vivid')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-pink-500/20 flex items-center justify-center text-pink-400 flex-shrink-0"><i class="fas fa-palette"></i></div>
                        <div><p class="text-sm font-semibold">Color Pop</p><p class="text-xs text-gray-400">Vibrant colors</p></div>
                    </button>
                    <button onclick="aiEnhance('sharp')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400 flex-shrink-0"><i class="fas fa-bolt"></i></div>
                        <div><p class="text-sm font-semibold">Sharp & Clear</p><p class="text-xs text-gray-400">Reduce blur</p></div>
                    </button>
                    <button onclick="aiEnhance('bw')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gray-500/20 flex items-center justify-center text-gray-300 flex-shrink-0"><i class="fas fa-circle-half-stroke"></i></div>
                        <div><p class="text-sm font-semibold">B&W Pro</p><p class="text-xs text-gray-400">Classic mono</p></div>
                    </button>
                    <button onclick="aiEnhance('warm')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-orange-500/20 flex items-center justify-center text-orange-400 flex-shrink-0"><i class="fas fa-fire"></i></div>
                        <div><p class="text-sm font-semibold">Warm Glow</p><p class="text-xs text-gray-400">Golden hour feel</p></div>
                    </button>
                    <button onclick="aiEnhance('cool')" class="w-full p-3 rounded-xl glass hover:bg-white/10 text-left flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-cyan-500/20 flex items-center justify-center text-cyan-400 flex-shrink-0"><i class="fas fa-snowflake"></i></div>
                        <div><p class="text-sm font-semibold">Cool Breeze</p><p class="text-xs text-gray-400">Cool tones</p></div>
                    </button>
                </div>
            </div>
        </aside>

        <!-- ══ CANVAS SECTION ══ -->
        <section id="canvasSection">
            <div class="canvas-area flex-1 flex items-start justify-center p-2 relative overflow-auto" style="flex:1; min-height:0;">
                <div id="canvasContainer" class="relative flex justify-center items-start" style="min-width:100%;">
                    <div id="placeholder" class="text-center p-8 sm:p-12">
                        <i class="fas fa-image text-5xl sm:text-6xl text-gray-700 mb-4"></i>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-500 mb-2">No Image Loaded</h2>
                        <p class="text-gray-600 mb-6 text-sm sm:text-base">Upload an image or choose a sample to start</p>
                        <button onclick="document.getElementById('fileInput').click()" class="btn-primary px-5 py-3 rounded-xl font-semibold text-sm">
                            <i class="fas fa-upload mr-2"></i> Upload Image
                        </button>
                    </div>
                    <div id="canvasWrapper">
                        <canvas id="canvas" class="hidden"></canvas>
                    </div>
                </div>

                <!-- Loading Overlay -->
                <div id="loadingOverlay" class="hidden absolute inset-0 bg-black/80 flex items-center justify-center flex-col gap-3 z-50">
                    <div class="loading-spinner"></div>
                    <p class="text-sm text-gray-300" id="loadingText">Processing with AI...</p>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div id="bottomBar" class="glass border-t border-white/10 px-4 py-2 flex items-center justify-between text-sm flex-shrink-0">
                <div class="flex items-center gap-3 text-gray-400">
                    <span id="imageInfo" class="text-xs">No image</span>
                </div>
                <div class="flex items-center gap-1 sm:gap-2">
                    <button onclick="zoom(-0.1)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span id="zoomLevel" class="text-xs w-10 text-center">100%</span>
                    <button onclick="zoom(0.1)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 w-8 h-8 flex items-center justify-center">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                    <button onclick="setZoom(1)" class="p-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs px-2">Fit</button>
                </div>
            </div>
        </section>
    </div>

    <input type="file" id="fileInput" accept="image/*" class="hidden">

    <script>
        // ── State ──
        const state = {
            originalImage: null,
            history: [], historyIndex: -1,
            adjustments: { brightness:100,contrast:100,saturation:100,hue:0,blur:0,sepia:0,grayscale:0,invert:0 },
            zoom: 1,
            drawing: false,
            isMouseDown: false,
            textStyle: { bold:false, italic:false, underline:false }
        };

        const canvas      = document.getElementById('canvas');
        const ctx         = canvas.getContext('2d');
        const placeholder = document.getElementById('placeholder');
        const fileInput   = document.getElementById('fileInput');
        const wrapper     = document.getElementById('canvasWrapper');

        // ── File input ──
        fileInput.addEventListener('change', e => { if(e.target.files[0]) loadImage(e.target.files[0]); });

        // ── Drag & Drop ──
        const dropZone = document.getElementById('dropZone');
        document.body.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
        document.body.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
        document.body.addEventListener('drop', e => {
            e.preventDefault(); dropZone.classList.remove('dragover');
            const f = e.dataTransfer.files[0];
            if(f && f.type.startsWith('image/')) loadImage(f);
        });

        function loadImage(file) {
            const reader = new FileReader();
            reader.onload = e => {
                const img = new Image();
                img.onload = () => {
                    state.originalImage = img;
                    canvas.width = img.width; canvas.height = img.height;
                    placeholder.classList.add('hidden');
                    canvas.classList.remove('hidden');
                    resetStateOnLoad();
                    showToast('Image loaded!', 'success');
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        function loadSampleImage(type) {
            const urls = {
                landscape: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1200',
                portrait:  'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=800'
            };
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                state.originalImage = img;
                canvas.width = img.width; canvas.height = img.height;
                placeholder.classList.add('hidden');
                canvas.classList.remove('hidden');
                resetStateOnLoad();
                showToast('Sample image loaded!', 'success');
            };
            img.onerror = () => generateSampleImage(type);
            img.src = urls[type];
        }

        function generateSampleImage(type) {
            canvas.width = 1200; canvas.height = type === 'landscape' ? 800 : 1000;
            placeholder.classList.add('hidden'); canvas.classList.remove('hidden');
            const g = ctx.createLinearGradient(0,0,canvas.width,canvas.height);
            if(type==='landscape'){ g.addColorStop(0,'#ff9966'); g.addColorStop(0.5,'#ff5e62'); g.addColorStop(1,'#ffa17f'); }
            else { g.addColorStop(0,'#667eea'); g.addColorStop(1,'#764ba2'); }
            ctx.fillStyle=g; ctx.fillRect(0,0,canvas.width,canvas.height);
            for(let i=0;i<50;i++){
                ctx.fillStyle=`rgba(255,255,255,${Math.random()*0.3})`;
                ctx.beginPath(); ctx.arc(Math.random()*canvas.width,Math.random()*canvas.height,Math.random()*50,0,Math.PI*2); ctx.fill();
            }
            const img=new Image();
            img.onload=()=>{ state.originalImage=img; resetStateOnLoad(); showToast('Sample loaded!','success'); };
            img.src=canvas.toDataURL();
        }

        function resetStateOnLoad() {
            state.history=[]; state.historyIndex=-1;
            state.adjustments={brightness:100,contrast:100,saturation:100,hue:0,blur:0,sepia:0,grayscale:0,invert:0};
            applyAdjustments(); saveHistory(); updateInfo();
        }

        // ── Adjustments ──
        function applyAdjustments() {
            if(!state.originalImage) return;
            const a = state.adjustments;
            ctx.filter = `brightness(${a.brightness}%) contrast(${a.contrast}%) saturate(${a.saturation}%) hue-rotate(${a.hue}deg) blur(${a.blur}px) sepia(${a.sepia}%) grayscale(${a.grayscale}%) invert(${a.invert}%)`;
            ctx.drawImage(state.originalImage,0,0);
            ctx.filter='none';
        }

        function updateAdjust(key, value) {
            state.adjustments[key] = parseInt(value);
            document.getElementById(key+'Val').textContent = value + (key==='hue'?'°':key==='blur'?'px':'%');
            applyAdjustments();
        }

        function resetAdjustments() {
            state.adjustments={brightness:100,contrast:100,saturation:100,hue:0,blur:0,sepia:0,grayscale:0,invert:0};
            document.querySelectorAll('#tab-adjust input[type="range"]').forEach(s=>{
                s.value = (s.id==='hue'||s.id==='blur') ? 0 : 100;
            });
            ['brightness','contrast','saturation'].forEach(k=>document.getElementById(k+'Val').textContent='100%');
            document.getElementById('hueVal').textContent='0°';
            document.getElementById('blurVal').textContent='0px';
            ['sepia','grayscale','invert'].forEach(k=>document.getElementById(k+'Val').textContent='0%');
            applyAdjustments();
        }

        // ── Presets ──
        const PRESETS = {
            none:     {brightness:100,contrast:100,saturation:100,hue:0,blur:0,sepia:0,grayscale:0,invert:0},
            vintage:  {brightness:105,contrast:90,saturation:80,hue:350,blur:0,sepia:40,grayscale:0,invert:0},
            cinematic:{brightness:95,contrast:130,saturation:110,hue:0,blur:0,sepia:20,grayscale:0,invert:0},
            warm:     {brightness:110,contrast:105,saturation:130,hue:15,blur:0,sepia:20,grayscale:0,invert:0},
            cool:     {brightness:100,contrast:110,saturation:120,hue:200,blur:0,sepia:0,grayscale:0,invert:0},
            noir:     {brightness:100,contrast:150,saturation:0,hue:0,blur:0,sepia:0,grayscale:100,invert:0},
            vivid:    {brightness:105,contrast:120,saturation:160,hue:0,blur:0,sepia:0,grayscale:0,invert:0},
            dream:    {brightness:115,contrast:90,saturation:110,hue:300,blur:2,sepia:0,grayscale:0,invert:0},
            dramatic: {brightness:90,contrast:140,saturation:120,hue:350,blur:0,sepia:10,grayscale:20,invert:0},
            sunset:   {brightness:110,contrast:115,saturation:130,hue:20,blur:0,sepia:30,grayscale:0,invert:0}
        };
        function applyPreset(p) { state.adjustments={...PRESETS[p]}; applyAdjustments(); showToast(`✨ ${p} applied!`,'success'); }

        // ── AI Enhance ──
        const AI_PRESETS = {
            auto:  {brightness:110,contrast:115,saturation:120,hue:0,blur:0,sepia:5,grayscale:0,invert:0},
            bright:{brightness:130,contrast:105,saturation:110,hue:0,blur:0,sepia:0,grayscale:0,invert:0},
            vivid: {brightness:105,contrast:120,saturation:150,hue:0,blur:0,sepia:0,grayscale:0,invert:0},
            sharp: {brightness:100,contrast:140,saturation:100,hue:0,blur:0,sepia:0,grayscale:0,invert:0},
            bw:    {brightness:105,contrast:120,saturation:0,hue:0,blur:0,sepia:0,grayscale:100,invert:0},
            warm:  {brightness:108,contrast:108,saturation:120,hue:18,blur:0,sepia:15,grayscale:0,invert:0},
            cool:  {brightness:102,contrast:108,saturation:115,hue:200,blur:0,sepia:0,grayscale:0,invert:0}
        };
        function aiEnhance(type) {
            showLoading(true);
            setTimeout(()=>{ state.adjustments={...AI_PRESETS[type]}; applyAdjustments(); saveHistory(); showLoading(false); showToast(`🤖 AI ${type} done!`,'success'); },1400);
        }

        function showLoading(show) { document.getElementById('loadingOverlay').classList.toggle('hidden',!show); }

        // ── Rotate / Flip ──
        function rotateImage(deg) {
            if(!state.originalImage) return;
            showLoading(true);
            setTimeout(()=>{
                const t=document.createElement('canvas'); t.width=canvas.height; t.height=canvas.width;
                const tc=t.getContext('2d');
                tc.translate(t.width/2,t.height/2); tc.rotate(deg*Math.PI/180); tc.drawImage(canvas,-canvas.width/2,-canvas.height/2);
                canvas.width=t.width; canvas.height=t.height; ctx.drawImage(t,0,0);
                const ni=new Image(); ni.onload=()=>{ state.originalImage=ni; applyAdjustments(); saveHistory(); updateInfo(); showLoading(false); showToast(`Rotated ${deg}°`,'success'); }; ni.src=canvas.toDataURL();
            },300);
        }

        function flipImage(dir) {
            if(!state.originalImage) return;
            const t=document.createElement('canvas'); t.width=canvas.width; t.height=canvas.height;
            const tc=t.getContext('2d');
            tc.translate(dir==='horizontal'?t.width:0, dir==='vertical'?t.height:0);
            tc.scale(dir==='horizontal'?-1:1, dir==='vertical'?-1:1);
            tc.drawImage(canvas,0,0);
            const ni=new Image(); ni.onload=()=>{ state.originalImage=ni; applyAdjustments(); saveHistory(); showToast(`Flipped ${dir}`,'success'); }; ni.src=t.toDataURL();
        }

        function setAspect(r) { showToast(`Aspect: ${r===0?'Free':r.toFixed(2)}`,'info'); }

        function resizeImage() {
            const w=parseInt(document.getElementById('resizeW').value), h=parseInt(document.getElementById('resizeH').value);
            if(!w||!h||!state.originalImage){ showToast('Enter valid dimensions','error'); return; }
            showLoading(true);
            setTimeout(()=>{
                const t=document.createElement('canvas'); t.width=w; t.height=h;
                t.getContext('2d').drawImage(state.originalImage,0,0,w,h);
                const ni=new Image(); ni.onload=()=>{ state.originalImage=ni; canvas.width=w; canvas.height=h; applyAdjustments(); saveHistory(); updateInfo(); showLoading(false); showToast(`Resized ${w}×${h}`,'success'); }; ni.src=t.toDataURL();
            },500);
        }

        // ── Text ──
        function setTextStyle(s) { state.textStyle[s]=!state.textStyle[s]; }
        function addText() {
            if(!state.originalImage){ showToast('Load an image first','error'); return; }
            const text=document.getElementById('textInput').value;
            const size=parseInt(document.getElementById('fontSize').value);
            const color=document.getElementById('textColor').value;
            const family=document.getElementById('fontFamily').value;
            ctx.save();
            let fs=''; if(state.textStyle.italic) fs+='italic '; if(state.textStyle.bold) fs+='bold ';
            fs+=`${size}px ${family}`;
            ctx.font=fs; ctx.fillStyle=color; ctx.textAlign='center'; ctx.textBaseline='middle';
            ctx.shadowColor='rgba(0,0,0,0.5)'; ctx.shadowBlur=8; ctx.shadowOffsetX=2; ctx.shadowOffsetY=2;
            ctx.fillText(text,canvas.width/2,canvas.height/2);
            if(state.textStyle.underline){ const w=ctx.measureText(text).width; ctx.fillRect(canvas.width/2-w/2,canvas.height/2+size/2,w,2); }
            ctx.restore(); saveHistory(); showToast('Text added!','success');
        }

        // ── Draw ──
        function setBrushColor(c){ document.getElementById('brushColor').value=c; }
        function toggleDraw(){ state.drawing=!state.drawing; canvas.style.cursor=state.drawing?'crosshair':'default'; showToast(state.drawing?'Drawing ON':'Drawing OFF','info'); }
        function clearCanvas(){ if(!state.originalImage) return; applyAdjustments(); saveHistory(); showToast('Cleared','info'); }

        let lastX=0, lastY=0;
        function getPos(e, rect){
            const sx=canvas.width/rect.width, sy=canvas.height/rect.height;
            return { x:(e.clientX-rect.left)*sx, y:(e.clientY-rect.top)*sy };
        }
        function drawLine(x,y){
            ctx.strokeStyle=document.getElementById('brushColor').value;
            ctx.lineWidth=parseInt(document.getElementById('brushSize').value);
            ctx.lineCap='round'; ctx.lineJoin='round';
            ctx.beginPath(); ctx.moveTo(lastX,lastY); ctx.lineTo(x,y); ctx.stroke();
            lastX=x; lastY=y;
        }

        canvas.addEventListener('mousedown', e=>{ if(!state.drawing) return; state.isMouseDown=true; const r=canvas.getBoundingClientRect(),p=getPos(e,r); lastX=p.x; lastY=p.y; });
        canvas.addEventListener('mousemove', e=>{ if(!state.drawing||!state.isMouseDown) return; const r=canvas.getBoundingClientRect(),p=getPos(e,r); drawLine(p.x,p.y); });
        canvas.addEventListener('mouseup', ()=>{ if(state.drawing&&state.isMouseDown){ state.isMouseDown=false; saveHistory(); } });
        canvas.addEventListener('mouseleave', ()=>{ state.isMouseDown=false; });

        canvas.addEventListener('touchstart', e=>{ if(!state.drawing) return; e.preventDefault(); const t=e.touches[0],r=canvas.getBoundingClientRect(); lastX=(t.clientX-r.left)*(canvas.width/r.width); lastY=(t.clientY-r.top)*(canvas.height/r.height); },{passive:false});
        canvas.addEventListener('touchmove', e=>{ if(!state.drawing) return; e.preventDefault(); const t=e.touches[0],r=canvas.getBoundingClientRect(); drawLine((t.clientX-r.left)*(canvas.width/r.width),(t.clientY-r.top)*(canvas.height/r.height)); },{passive:false});
        canvas.addEventListener('touchend', ()=>{ if(state.drawing) saveHistory(); });

        // ── Zoom ──
        function zoom(d){ state.zoom=Math.max(0.1,Math.min(3,state.zoom+d)); wrapper.style.transform=`scale(${state.zoom})`; document.getElementById('zoomLevel').textContent=Math.round(state.zoom*100)+'%'; }
        function setZoom(v){ state.zoom=v; wrapper.style.transform=`scale(${v})`; document.getElementById('zoomLevel').textContent=Math.round(v*100)+'%'; }

        // ── History ──
        function saveHistory(){
            state.history=state.history.slice(0,state.historyIndex+1);
            state.history.push(canvas.toDataURL()); state.historyIndex++;
            if(state.history.length>30){ state.history.shift(); state.historyIndex--; }
        }
        function undo(){
            if(state.historyIndex>0){ state.historyIndex--; restoreHistory(); showToast('Undo','info'); }
        }
        function redo(){
            if(state.historyIndex<state.history.length-1){ state.historyIndex++; restoreHistory(); showToast('Redo','info'); }
        }
        function restoreHistory(){
            const img=new Image(); img.onload=()=>{ state.originalImage=img; canvas.width=img.width; canvas.height=img.height; applyAdjustments(); }; img.src=state.history[state.historyIndex];
        }
        function resetImage(){ if(!state.originalImage) return; resetAdjustments(); showToast('Reset','info'); }

        // ── Download ──
        function downloadImage(){
            if(!state.originalImage){ showToast('No image','error'); return; }
            const a=document.createElement('a'); a.download=`abdullahAI-${Date.now()}.png`; a.href=canvas.toDataURL(); a.click();
            showToast('🎉 Downloaded!','success');
        }

        // ── Tabs ──
        function setActiveTool(tool){
            document.querySelectorAll('.tool-btn[data-tool]').forEach(b=>b.classList.remove('active'));
            document.querySelector(`[data-tool="${tool}"]`).classList.add('active');
            document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
            document.getElementById('tab-'+tool).classList.add('active');
            // On mobile, open panel automatically when a tool is selected
            if(window.innerWidth<=768){ openPanel(); }
        }

        // ── Mobile Panel Toggle ──
        function togglePanel(){
            const p=document.getElementById('toolPanel');
            p.classList.toggle('open');
        }
        function openPanel(){
            document.getElementById('toolPanel').classList.add('open');
        }

        // ── Info ──
        function updateInfo(){ if(canvas.width) document.getElementById('imageInfo').textContent=`${canvas.width} × ${canvas.height}px`; }

        // ── Toast ──
        function showToast(msg, type){
            const c={success:'from-green-500 to-emerald-500',error:'from-red-500 to-pink-500',info:'from-blue-500 to-purple-500'};
            const t=document.createElement('div');
            t.className=`fixed bottom-6 left-1/2 -translate-x-1/2 px-5 py-3 rounded-xl bg-gradient-to-r ${c[type]} text-white text-sm font-medium shadow-2xl z-50 whitespace-nowrap`;
            t.textContent=msg; document.body.appendChild(t);
            setTimeout(()=>t.remove(),2500);
        }

        // ── Keyboard ──
        document.addEventListener('keydown', e=>{
            if(e.ctrlKey&&e.key==='o'){ e.preventDefault(); fileInput.click(); }
            if(e.ctrlKey&&e.key==='s'){ e.preventDefault(); downloadImage(); }
            if(e.ctrlKey&&e.key==='z'){ e.preventDefault(); undo(); }
            if(e.ctrlKey&&e.key==='y'){ e.preventDefault(); redo(); }
        });

        // Auto-save on slider input
        ['change','input'].forEach(evt=>{
            document.addEventListener(evt, e=>{
                if(e.target.matches('#tab-adjust input[type="range"]')){
                    clearTimeout(window.saveTimer);
                    window.saveTimer=setTimeout(saveHistory,800);
                }
            });
        });
    </script>
</body>
</html>
<?php include_once 'includes/footer.php'; ?>
