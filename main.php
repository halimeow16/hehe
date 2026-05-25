<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/home.css">
  <link rel="stylesheet" href="styles/presets.css">
  <link rel="stylesheet" href="styles/manual.css">
  <link rel="stylesheet" href="styles/macro.css">
  <link rel="stylesheet" href="styles/account.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="logo">
      <img src="assets/images/logo.png" alt="">
      <h1>Robobo</h1>
    </div>
    <button class="emergency-btn"><span><img src="assets/images/emergency.png" alt="EmergencyIcon" width="50px" height=""></span>Emergency Stop</button>
    <a href="logout.php" style="text-decoration: none;" class="logout">
      <button class="logout-btn">
        <span><img src="assets/images/logout.png" alt="logoutIcon"></span>
        Logout
      </button>
    </a>

  </header>
  <main>
    <nav class="side-menu">
      <ul class="nav-list">
        <li class="nav-item">
          <button class="nav-link" data-page="home">
            <div class="icon-box">
              <span class="icon-img"><img src="assets/images/home.png" alt="homeIcon"></span> 
            </div>
            <span class="nav-text">Home</span>
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-page="presets">
            <div class="icon-box">
              <span class="icon-img"><img src="assets/images/presets.png" alt="presetsIcon"></span>
            </div>
            <span class="nav-text">Presets</span>
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-page="manual">
            <div class="icon-box">
              <span class="icon-img"><img src="assets/images/manual.png" alt="manualIcon"></span>
            </div>
            <span class="nav-text">Control</span>
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-page="account">
            <div class="icon-box">
              <span class="icon-img"><img src="assets/images/account.png" alt="accountIcon"></span>
            </div>
            <span class="nav-text">Account</span>
          </button>
        </li>
      </ul>
    </nav>

    <div class="container"></div>

    <div id="home" class="page-section">
      <div class="battery">
        <p>Battery</p>

        <div class="battery-wrapper">
          <img src="assets/images/battery.png" alt="batteryIcon">
          <div class="bars-container">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
          </div>
        </div>

        <p>80%</p>
      </div>

      <div class="status">
        <p>Status</p>
        <img id="statusIcon" src="assets/images/status-offline.png" alt="Status">
        <p id="statusText">Inactive</p>
      </div>

    </div>

    <div id="presets" class="page-section" style="display: none;">
      <div class="presets-container">
        
        <div class="preset-item" data-command="ORBIT">
          <div class="icon-box">
            <span class="icon-img"><img src="assets/images/orbit.png" alt="Orbit"></span>
          </div>
          <span class="nav-text">Orbit</span>
        </div>

        <div class="preset-item" data-command="SQUARE">
          <div class="icon-box">
            <span class="icon-img"><img src="assets/images/square.png" alt="Square"></span>
          </div>
          <span class="nav-text">Square</span>
        </div>

        <div class="preset-item" data-command="STAR">
          <div class="icon-box">
            <span class="icon-img"><img src="assets/images/star.png" alt="Star"></span>
          </div>
          <span class="nav-text">Star</span>
        </div>

        <div class="preset-item" data-command="INFINITY">
          <div class="icon-box">
            <span class="icon-img"><img src="assets/images/infinity.png" alt="Infinity"></span>
          </div>
          <span class="nav-text">Infinity</span>
        </div>

      </div>
    </div>
    
    <div id="manual" class="page-section" style="display: none;">
      <div class="manual-container">
        
        <div class="header-buttons">
          <div class="replay-controls">
            <button class="replay-btn" type="button" onclick="replayRecordedMovement()">Replay</button>
            <span class="replay-status" id="replayStatus">Recording movements</span>
          </div>

          <div class="macro-header">
            <button class="macro-btn nav-link"> <span class="macro-icon"><img src="assets/images/macro.png" alt="macroIcon"></span>
              <span class="nav-text">Auto</span>
            </button>
          </div>

          <button class="fullscreen-btn" onclick="toggleFullscreen()">
            <img src="assets/images/full-screen.png" alt="Fullscreen">
          </button>
        </div>
      
        <div class="controls-layout">
          
          <div class="dpad">
            <button class="d-btn up"
              onmousedown="sendCommand('UP')"
              onmouseup="sendCommand('STOP')"
              onmouseleave="sendCommand('STOP')"
              ontouchstart="sendCommand('UP')"
              ontouchend="sendCommand('STOP')"><div class="arrow-up"><img src="assets/images/arrowUp.png" alt="arrowUp" draggable="false"></div></button>
            <div class="dpad-middle">
              <button class="d-btn left" 
                onmousedown="sendCommand('LEFT')"
                onmouseup="sendCommand('STOP')"
                onmouseleave="sendCommand('STOP')"
                ontouchstart="sendCommand('LEFT')"
                ontouchend="sendCommand('STOP')"><div class="arrow-left"><img src="assets/images/arrowLeft.png" alt="arrowLeft" draggable="false"></div></button>
              <button class="d-btn right"
                onmousedown="sendCommand('RIGHT')"
                onmouseup="sendCommand('STOP')"
                onmouseleave="sendCommand('STOP')"
                ontouchstart="sendCommand('RIGHT')"
                ontouchend="sendCommand('STOP')"><div class="arrow-right"><img src="assets/images/arrowRight.png" alt="arrowRight" draggable="false"></div></button>
            </div>
            <button class="d-btn down"
              onmousedown="sendCommand('DOWN')"
              onmouseup="sendCommand('STOP')"
              onmouseleave="sendCommand('STOP')"
              ontouchstart="sendCommand('DOWN')"
              ontouchend="sendCommand('STOP')"><div class="arrow-down"><img src="assets/images/arrowDown.png" alt="arrowDown" draggable="false"></div></button>
          </div>

          <div class="speed-control">
            <div class="slider-wrapper">
              <span class="speed-value">230</span>
              <input type="range" min="230" max="255" value="230" class="vertical-slider" id="speedSlider">
            </div>
            <span class="nav-text">Speed</span>
          </div>

        </div>
      </div>
    </div>

    <div id="account" class="page-section" style="display: none;">
      <div class="account-container">
        
        <form class="password-form">
          <div class="input-group">
            <label for="new-password">New Password:</label>
            <input type="password" id="new-password" class="account-input">
          </div>

          <div class="input-group">
            <label for="retype-password">Retype Password:</label>
            <input type="password" id="retype-password" class="account-input">
          </div>

          <div class="form-actions">
            <button type="submit" class="change-pw-btn">Change Password</button>
          </div>
        </form>

      </div>
    </div>
    
  </main>
  <footer>

  </footer>
  <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
    // ====================== MQTT Setup ======================
    const broker = "wss://broker.hivemq.com:8884/mqtt";
    const controlTopic = "robobo/robot/control";
    const statusTopic = "robobo/robot/status2";

    const client = mqtt.connect(broker);

    client.on("connect", () => {
        console.log("✅ Connected to MQTT Broker");

        // Subscribe to both topics
        client.subscribe(controlTopic, (err) => {
            if (!err) console.log(`Subscribed to control: ${controlTopic}`);
        });

        client.subscribe(statusTopic, (err) => {
            if (!err) console.log(`Subscribed to status: ${statusTopic}`);
        });
    });

    client.on("message", (topic, payload) => {
      const message = payload.toString().trim().toLowerCase();

      console.log(`Received on ${topic}: ${message}`);

      if (topic === statusTopic) {
          updateRobotStatus(message);
      }
    });

    client.on("error", (err) => {
        console.error("MQTT Error:", err);
    });

    // ====================== Movement Recording ======================
    const recordableCommands = new Set(["UP", "DOWN", "LEFT", "RIGHT", "STOP"]);
    let movementSessionId = createMovementSessionId();
    const recordedMovements = [];
    let lastRecordedAt = null;
    let isReplaying = false;

    function createMovementSessionId() {
        return `manual-${Date.now()}-${Math.random().toString(16).slice(2)}`;
    }

    function resetRecordedMovements() {
        recordedMovements.length = 0;
        lastRecordedAt = null;
        movementSessionId = createMovementSessionId();
        updateReplayStatus("Recording movements");
    }

    function getCurrentSpeed() {
        return Number(document.getElementById("speedSlider").value);
    }

    function updateReplayStatus(message) {
        const status = document.getElementById("replayStatus");
        if (status) status.textContent = message;
    }

    function recordMovement(cmd) {
        if (isReplaying || !recordableCommands.has(cmd)) return;

        const now = Date.now();
        const delayMs = lastRecordedAt === null ? 0 : now - lastRecordedAt;
        lastRecordedAt = now;

        const movement = {
            command: cmd,
            speed: getCurrentSpeed(),
            delay_ms: delayMs
        };

        recordedMovements.push(movement);
        updateReplayStatus(`${recordedMovements.length} movement${recordedMovements.length === 1 ? "" : "s"} recorded`);

        fetch("movement_api.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                action: "record",
                session_id: movementSessionId,
                ...movement
            })
        }).catch(err => console.warn("Movement was not saved:", err));
    }

    function wait(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    async function replayRecordedMovement() {
        if (isReplaying) return;

        let movements = [...recordedMovements];

        if (movements.length === 0) {
            try {
                const response = await fetch("movement_api.php?action=latest");
                const data = await response.json();
                movements = data.movements || [];
            } catch (err) {
                console.warn("Could not load saved movements:", err);
            }
        }

        if (movements.length === 0) {
            updateReplayStatus("No movements recorded yet");
            return;
        }

        isReplaying = true;
        const replayBtn = document.querySelector(".replay-btn");
        if (replayBtn) replayBtn.disabled = true;
        updateReplayStatus("Replaying...");
        sendCommand("REPLAY_START", { skipRecord: true });

        for (const movement of movements) {
            await wait(Number(movement.delay_ms) || 0);
            if (typeof movement.speed !== "undefined") {
                sendCommand("S:" + movement.speed, { skipRecord: true });
            }
            sendCommand(movement.command, { skipRecord: true });
        }

        sendCommand("STOP", { skipRecord: true });
        sendCommand("REPLAY_END", { skipRecord: true });
        isReplaying = false;
        if (replayBtn) replayBtn.disabled = false;
        resetRecordedMovements();
        updateReplayStatus(`Replayed ${movements.length} movement${movements.length === 1 ? "" : "s"} - recording reset`);
    }

    // ====================== Send Command ======================
    function sendCommand(cmd, options = {}) {
        if (!options.skipRecord) recordMovement(cmd);

        if (client.connected()) {
            console.log("Sending:", cmd);
            client.publish(controlTopic, cmd);
        } else {
            console.warn("Cannot send - MQTT not connected");
        }
    }

    // ====================== Status Update ======================
    function updateRobotStatus(status) {
      const icon = document.getElementById('statusIcon');
      const text = document.getElementById('statusText');

      if (status === "active") {
          icon.src = "assets/images/status-active.png";
          text.textContent = "Active";
          text.style.color = "#4ade80";
      } else if (status === "inactive") {
          icon.src = "assets/images/status-offline.png";
          text.textContent = "Inactive";
          text.style.color = "#ef4444";
      } else {
          // fallback
          icon.src = "assets/images/status-offline.png";
          text.textContent = "Inactive";
          text.style.color = "#ef4444";
      }
    }
    function initStatus() {
      const icon = document.getElementById('statusIcon');
      const text = document.getElementById('statusText');
      icon.src = "assets/images/status-offline.png";
      text.textContent = "Connecting...";
      text.style.color = "#eab308";   // yellow
    }

    initStatus();

    // ====================== Existing Code (Cleaned) ======================
    document.querySelector('.emergency-btn').addEventListener('click', () => {
        sendCommand("EMERGENCY_STOP");
    });

    // Navigation
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('[data-page]');
        if (btn) {
            const targetPageId = btn.getAttribute('data-page');
            showPage(targetPageId);

            if (btn.classList.contains('nav-link')) {
                document.querySelectorAll('.icon-box').forEach(box => {
                    box.style.border = "1px solid rgba(255, 255, 255, 0.1)";
                });
                const iconBox = btn.querySelector('.icon-box');
                if (iconBox) iconBox.style.border = "1px solid #fff";
            }
        }
    });

    // Speed slider
    const slider = document.getElementById('speedSlider');
    const speedText = document.querySelector('.speed-value');

    slider.oninput = function() {
        let speed = this.value;
        speedText.innerHTML = speed;
        sendCommand("S:" + speed);
    };

    function toggleFullscreen() {
        const manualElem = document.getElementById("manual");
        if (!document.fullscreenElement) {
            manualElem.requestFullscreen().catch(err => alert(`Error: ${err.message}`));
        } else {
            document.exitFullscreen();
        }
    }

    function showPage(pageId) {
        document.querySelectorAll('.page-section').forEach(section => {
            section.style.display = 'none';
        });
        const target = document.getElementById(pageId);
        if (target) target.style.display = 'flex';
    }

    // Presets
    document.querySelectorAll('.preset-item').forEach(item => {
        item.addEventListener('click', () => {
            const command = item.getAttribute('data-command');
            if (command) sendCommand(command);
        });
    });

    // Auto / Manual toggle
    const macroBtn = document.querySelector('.macro-btn');
    const macroText = macroBtn.querySelector('.nav-text');
    let isAutoOn = false;

    macroBtn.addEventListener('click', () => {
        isAutoOn = !isAutoOn;
        macroBtn.classList.toggle('active', isAutoOn);
        macroText.textContent = isAutoOn ? "Manual" : "Auto";
        sendCommand(isAutoOn ? "AUTO" : "MANUAL");
    });

    // Keyboard controls
    const keyMap = {
        "w": "UP", "arrowup": "UP",
        "a": "LEFT", "arrowleft": "LEFT",
        "s": "DOWN", "arrowdown": "DOWN",
        "d": "RIGHT", "arrowright": "RIGHT"
    };

    let activeKey = null;

    document.addEventListener("keydown", (e) => {
        const key = e.key.toLowerCase();
        if (keyMap[key] && activeKey !== key) {
            activeKey = key;
            sendCommand(keyMap[key]);
        }
    });

    document.addEventListener("keyup", (e) => {
        const key = e.key.toLowerCase();
        if (keyMap[key]) {
            activeKey = null;
            sendCommand("STOP");
        }
    });

    // Prevent context menu and touch issues
    document.addEventListener("contextmenu", e => e.preventDefault());
    document.addEventListener("touchstart", e => {
        if (e.target.closest(".dpad")) e.preventDefault();
    }, { passive: false });

    // Initial page
    showPage("home");

    // Initial status (will be updated via retained message)
    updateRobotStatus("inactive");
</script>
</body>
</html>
