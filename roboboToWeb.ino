#include <WiFi.h>
#include <PubSubClient.h>
#include <ESP32Servo.h>
#include <WiFiManager.h>

// --- WiFi & MQTT Config ---
const char* mqtt_server = "broker.hivemq.com"; 
const char* topic = "robobo/robot/control";
unsigned long lastMqttAttempt = 0;
const unsigned long mqttRetryInterval = 5000; // 5 seconds

// === L298N Motor Driver Pins ===
const int IN1 = 27;   // Motor A
const int IN2 = 14;
const int IN3 = 26;   // Motor B
const int IN4 = 25;

const int ENA = 33;   // PWM Motor A
const int ENB = 32;   // PWM Motor B

// === Ultrasonic + Servo ===
#define TRIG_PIN 4
#define ECHO_PIN 5
#define SERVO_PIN 13

#define LEFT_POS   180
#define CENTER_POS 90
#define RIGHT_POS  0
#define SAFE_DISTANCE 30

Servo myServo;
WiFiManager wm;
WiFiServer server(80);

bool autoMode = false;
volatile bool emergencyStop = false;
int currentSpeed = 230;
int autoSpeed = 180;
int turnSpeed = 210;
bool isAutoRunning = false;
unsigned long bootPressTime = 0;
bool wifiResetTriggered = false;

WiFiClient espClient;
PubSubClient client(espClient);
#define RESET_WIFI_PIN 0  // BOOT button

// ======== Motor Functions ========
void setMotorSpeed(uint8_t speedA, uint8_t speedB) {
  ledcWrite(ENA, speedA);
  ledcWrite(ENB, speedB);
}

void driveForward(uint8_t s) {
  digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
  digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
  setMotorSpeed(s, s);
  Serial.println("→ Forward");
}

void driveBackward(uint8_t s) {
  digitalWrite(IN1, LOW); digitalWrite(IN2, HIGH);
  digitalWrite(IN3, LOW); digitalWrite(IN4, HIGH);
  setMotorSpeed(s, s);
  Serial.println("← Backward");
}

void turnRight(uint8_t s) {
  digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW);  digitalWrite(IN4, HIGH);
  setMotorSpeed(s, s);
  Serial.println("↻ Right");
}

void turnLeft(uint8_t s) {
  digitalWrite(IN1, LOW);  digitalWrite(IN2, HIGH);
  digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
  setMotorSpeed(s, s);
  Serial.println("↺ Left");
}

void stopMotors() {
  digitalWrite(IN1, LOW); digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW); digitalWrite(IN4, LOW);
  setMotorSpeed(0, 0);
  Serial.println("■ Stop");
}

void checkWiFiResetButton() {
  if (digitalRead(0) == LOW) {

    if (bootPressTime == 0) {
      bootPressTime = millis();
    }

    if (!wifiResetTriggered && (millis() - bootPressTime > 3000)) {
      Serial.println("🔥 BOOT LONG PRESS → RESETTING WiFi");

      wifiResetTriggered = true;

      delay(200);

      wm.resetSettings();
      ESP.restart();
    }

  } else {
    bootPressTime = 0;
  }
}

bool connectWiFiWithButtonCheck() {
  Serial.println("Connecting WiFi (manual mode)...");

  WiFi.begin(); // tries saved credentials

  unsigned long startAttemptTime = millis();

  while (WiFi.status() != WL_CONNECTED) {

    // ⭐ BOOT BUTTON CHECK (IMPORTANT)
    if (digitalRead(RESET_WIFI_PIN) == LOW) {
      Serial.println("🔥 BOOT pressed during WiFi connect → RESET WiFi");
      wm.resetSettings();
      delay(500);
      ESP.restart();
    }

    delay(200);
    Serial.print(".");

    // timeout after 15 seconds
    if (millis() - startAttemptTime > 15000) {
      Serial.println("\nWiFi connect failed (timeout)");
      return false;
    }
  }

  Serial.println("\nWiFi Connected!");
  Serial.println(WiFi.localIP());
  return true;
}

void moveForwardTimed(int duration) {
  driveForward(currentSpeed);
  for (int t = 0; t < duration; t += 50) {
    if (emergencyStop) break;
    delay(50);
    client.loop();
  }
  stopMotors();
  delay(100);
}

void turnRightTimed(int duration) {
  turnRight(currentSpeed);
  for (int t = 0; t < duration; t += 50) {
    if (emergencyStop) break;
    delay(50);
    client.loop();
  }
  stopMotors();
  delay(100);
}

void turnLeftTimed(int duration) {
  turnLeft(currentSpeed);
  for (int t = 0; t < duration; t += 50) {
    if (emergencyStop) break;
    delay(50);
    client.loop();
  }
  stopMotors();
  delay(100);
}

// ======== Predefined Patterns ========
void runStar() {
  isAutoRunning = true;
  emergencyStop = false;
  Serial.println("⭐ Running STAR");
  for (int i = 0; i < 5; i++) {
    if (emergencyStop) break;
    moveForwardTimed(1200);
    if (emergencyStop) break;
    turnRightTimed(650);
  }
  stopMotors();
  isAutoRunning = false;
}

void runInfinity() {
  isAutoRunning = true;
  emergencyStop = false;
  Serial.println("∞ Running INFINITY");

  for (int i = 0; i < 20; i++) {
    if (emergencyStop) break;
    digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
    digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
    setMotorSpeed(currentSpeed - 120, currentSpeed);
    for (int t = 0; t < 100; t += 20) {
      if (emergencyStop) break;
      delay(20);
      client.loop();
    }
  }

  for (int i = 0; i < 20; i++) {
    if (emergencyStop) break;
    digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
    digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
    setMotorSpeed(currentSpeed, currentSpeed - 120);
    for (int t = 0; t < 100; t += 20) {
      if (emergencyStop) break;
      delay(20);
      client.loop();
    }
  }

  stopMotors();
  isAutoRunning = false;
}

void runSquare() {
  isAutoRunning = true;
  emergencyStop = false;
  Serial.println("⬜ Running SQUARE");
  for (int i = 0; i < 4; i++) {
    if (emergencyStop) break;
    moveForwardTimed(1200);
    if (emergencyStop) break;
    turnRightTimed(500);
  }
  stopMotors();
  isAutoRunning = false;
}

void runOrbit() {
  isAutoRunning = true;
  emergencyStop = false;
  Serial.println("🪐 Running ORBIT");
  for (int i = 0; i < 50; i++) {
    if (emergencyStop) break;
    digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
    digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
    setMotorSpeed(currentSpeed - 100, currentSpeed);
    for (int t = 0; t < 100; t += 20) {
      if (emergencyStop) break;
      delay(20);
      client.loop();
    }
  }
  stopMotors();
  isAutoRunning = false;
}

// ======== Ultrasonic Functions ========
long getDistance() {
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);
  long duration = pulseIn(ECHO_PIN, HIGH, 30000);
  long distance = duration * 0.034 / 2;
  return distance;
}

// ======== Auto-Navigate Logic (integrated working scan code) ========
// ======== Improved Auto-Navigate Logic ========
void autoNavigate() {
  long centerDist = getDistance();
  Serial.print("Center: "); Serial.println(centerDist);

  if (centerDist > SAFE_DISTANCE) {
    Serial.println("FORWARD");
    driveForward(autoSpeed);
    delay(200);
    return;
  }

  Serial.println("OBSTACLE DETECTED - SCANNING");
  stopMotors();
  delay(200);

  long leftDist, rightDist;

  // Scan loop until a path is found
  while (true) {
    // Look LEFT
    myServo.write(LEFT_POS);
    delay(400);
    leftDist = getDistance();

    // Look RIGHT
    myServo.write(RIGHT_POS);
    delay(400);
    rightDist = getDistance();

    // Return to center
    myServo.write(CENTER_POS);
    delay(300);

    Serial.print("Left: "); Serial.print(leftDist);
    Serial.print(" Right: "); Serial.println(rightDist);

    // Path available?
    if (leftDist > SAFE_DISTANCE || rightDist > SAFE_DISTANCE) {
      if (leftDist > rightDist) {
        Serial.println("TURN LEFT");
        turnLeft(turnSpeed);
        delay(700);
      } else {
        Serial.println("TURN RIGHT");
        turnRight(turnSpeed);
        delay(700);
      }
      stopMotors();
      break; // exit while-loop, now forward is clear
    } else {
      // No path, move backward and rescan
      Serial.println("ALL PATHS BLOCKED, MOVING BACKWARD");
      driveBackward(autoSpeed);
      delay(1000);
      stopMotors();
      delay(200);
    }
  }
}

// ======== MQTT Callback ========
void callback(char* topic, byte* payload, unsigned int length) {
  String message = "";
  for (unsigned int i = 0; i < length; i++) message += (char)payload[i];
  message.trim();
  Serial.println("Received: [" + message + "]");

  emergencyStop = false;

  if (message == "EMERGENCY_STOP") {
    Serial.println("🚨 EMERGENCY STOP!");
    emergencyStop = true;
    stopMotors();
    delay(200);
    return;
  }

  if (message == "UP") driveForward(currentSpeed);
  else if (message == "DOWN") driveBackward(currentSpeed);
  else if (message == "LEFT") turnLeft(currentSpeed);
  else if (message == "RIGHT") turnRight(currentSpeed);
  else if (message == "STOP") stopMotors();
  else if (message == "REPLAY_START") {
    autoMode = false;
    emergencyStop = false;
    Serial.println("Replay started");
  }
  else if (message == "REPLAY_END") {
    stopMotors();
    Serial.println("Replay ended");
  }
  else if (message == "STAR") runStar();
  else if (message == "INFINITY") runInfinity();
  else if (message == "SQUARE") runSquare();
  else if (message == "ORBIT") runOrbit();
  else if (message == "AUTO") {
    autoMode = true;
    Serial.println("AUTO MODE ON");
  }
  else if (message == "MANUAL") {
    autoMode = false;
    stopMotors();
    Serial.println("AUTO MODE OFF");
  }
  else if (message.startsWith("S:")) {
    int newSpeed = message.substring(2).toInt();
    currentSpeed = constrain(newSpeed, 0, 255);
    Serial.println("Speed set to: " + String(currentSpeed));
  }
}

void reconnect() {
  // Don't spam reconnect attempts
  if (millis() - lastMqttAttempt < mqttRetryInterval) return;
  lastMqttAttempt = millis();

  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi not ready, skipping MQTT...");
    return;
  }

  Serial.print("Attempting MQTT connection...");

  String clientId = "ESP32Robot-" + String(random(0xffff), HEX);

  // TRY CONNECT WITH TIME LIMIT
  unsigned long start = millis();
  bool connected = client.connect(clientId.c_str());

  if (connected) {
    Serial.println(" connected!");
    client.subscribe(topic);
    Serial.println("Subscribed to topic");
  } 
  else {
    Serial.print(" failed, rc=");
    Serial.println(client.state());

    if (millis() - start > 2000) {
      Serial.println("MQTT timeout avoided hang");
    }
  }
}

void setup() {
  Serial.begin(115200);
  delay(1000);
  Serial.println("\n=== ESP32 Robot Control Starting ===");

  ESP32PWM::allocateTimer(0);
  ESP32PWM::allocateTimer(1);
  ESP32PWM::allocateTimer(2);
  ESP32PWM::allocateTimer(3);

  // The library will automatically pick a timer that isn't 
  // being used by the motor's 5000Hz frequency.
  myServo.setPeriodHertz(50); // Standard 50Hz for servos
  myServo.attach(SERVO_PIN, 500, 2400);
  myServo.write(CENTER_POS);

  // Motor pins
  pinMode(IN1, OUTPUT); pinMode(IN2, OUTPUT);
  pinMode(IN3, OUTPUT); pinMode(IN4, OUTPUT);
  pinMode(ENA, OUTPUT); pinMode(ENB, OUTPUT);

  const int pwmFreq = 5000;
  const int pwmResolution = 8;
  ledcAttach(ENA, pwmFreq, pwmResolution);
  ledcAttach(ENB, pwmFreq, pwmResolution);

  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  stopMotors();

  pinMode(RESET_WIFI_PIN, INPUT_PULLUP);

  Serial.println("Starting WiFiManager...");

  bool wifiOK = connectWiFiWithButtonCheck();

  if (!wifiOK) {
    Serial.println("Starting WiFiManager fallback AP mode...");

    wm.setConfigPortalTimeout(120);
    wm.autoConnect("Robobo", "12345678");
  }


  Serial.println("WiFi Connected!");
  Serial.println(WiFi.localIP());
  server.begin();

  // MQTT
  client.setServer(mqtt_server, 1883);
  client.setCallback(callback);
  client.setKeepAlive(15);
}

void loop() {
  checkWiFiResetButton();

  if (!client.connected()) reconnect();
  client.loop();
  if (autoMode && !emergencyStop) autoNavigate();
  
}
