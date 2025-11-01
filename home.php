<!DOCTYPE HTML>
<html>
  <head>
    <title>ESP32 WITH MYSQL DATABASE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="home_styles.css">
  </head>
  
  <body>
    <div class="topnav">
      <h3>Smart Home</h3>
    </div>
    
    <br>
    
    <!-- __ DISPLAYS MONITORING AND CONTROLLING ____________________________________________________________________________________________ -->
    
		
        <!-- ======================================================================================================= -->
        
        <!-- == CONTROLLING ======================================================================================== -->
        <div class="content">
      <div class="cards">
	  
		<div class="card">
      <script src='home_scripts.js'></script>
          <div class="card header">
            <h3 style="font-size: 1rem;">ROOM LIGHTS</h3>
          </div>
          
          <!-- Buttons for controlling the LEDs on Slave 2. ************************** -->
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Sitting Room</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_01" onclick="GetTogBtnLEDState('ESP32_01_TogLED_01')">
            <div class="sliderTS"></div>
          </label>
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Kitchen</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_02" onclick="GetTogBtnLEDState('ESP32_01_TogLED_02')">
            <div class="sliderTS"></div>
          </label>
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Bedroom</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_03" onclick="GetTogBtnLEDState('ESP32_01_TogLED_03')">
            <div class="sliderTS"></div>
          </label>
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Bathroom</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_04" onclick="GetTogBtnLEDState('ESP32_01_TogLED_04')">
            <div class="sliderTS"></div>
          </label>
          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Garage</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_05" onclick="GetTogBtnLEDState('ESP32_01_TogLED_05')">
            <div class="sliderTS"></div>
          </label>
          
          
		  
		  <div class="card header">
            <h3 style="font-size: 1rem;">AUTO MODE</h3>
          </div>
		  
		  <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Street Light</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_09" onclick="GetTogBtnLEDState('ESP32_01_TogLED_09')">
            <div class="sliderTS"></div>
          </label>
		  <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Garage Door</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_10" onclick="GetTogBtnLEDState('ESP32_01_TogLED_10')">
            <div class="sliderTS"></div>
          </label>

        </div> 
		
		
		<div class="content">
      <div class="cards">
        
        <!-- == MONITORING ======================================================================================== -->
        <div class="card">
          <div class="card header">
            <h3 style="font-size: 1rem;">Toggle</h3>
          </div>

          <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Fan</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_06" onclick="GetTogBtnLEDState('ESP32_01_TogLED_06')">
            <div class="sliderTS"></div>
          </label>
		  
		  <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Street Light</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_07" onclick="GetTogBtnLEDState('ESP32_01_TogLED_07')">
            <div class="sliderTS"></div>
          </label>
		  
		  <h4 class="LEDColor"><i class="fas fa-lightbulb"></i> Garage Door</h4>
          <label class="switch">
            <input type="checkbox" id="ESP32_01_TogLED_08" onclick="GetTogBtnLEDState('ESP32_01_TogLED_08')">
            <div class="sliderTS"></div>
          </label>
		  
        </div>
        <!-- ======================================================================================================= -->
		<div class="content">
      <div class="cards">
        
        <!-- == MONITORING ======================================================================================== -->
        <div class="card">
          <div class="card header">
            <h3 style="font-size: 1rem;">MONITORING</h3>
          </div>
          
          <!-- Displays the humidity and temperature values received from ESP32. *** -->
          <h4 class="temperatureColor"><i class="fas fa-thermometer-half"></i> TEMPERATURE : <span class="reading"><span id="ESP32_01_Temp"></span> &deg;C</span></h4>
          <h4 class="humidityColor"><i class="fas fa-tint"></i> HUMIDITY : <span class="reading"><span id="ESP32_01_Humd"></span> &percnt;</span></h4>
          <!-- *********************************************************************** -->
          
          <p class="statusreadColor"><span>Status Read Sensor AHT10 : </span><span id="ESP32_01_Status_Read_AHT10"></span></p>
		  
		  <div class="card header" style="border-radius: 15px;">
            <h3 style="font-size: 0.7rem;">LAST TIME RECEIVED DATA FROM ESP32 [ <span id="ESP32_01_LTRD"></span> ]</h3>
            <button onclick="window.open('recordtable.php', '_blank');">Open Record Table</button>
            <h3 style="font-size: 0.7rem;"></h3>
        </div>
		  
        </div>

        <br>
    <!-- ___________________________________________________________________________________________________________________________________ -->
  </body>
</html>