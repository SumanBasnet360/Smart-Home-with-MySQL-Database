
      //------------------------------------------------------------
      document.getElementById("ESP32_01_Temp").innerHTML = "NN"; 
      document.getElementById("ESP32_01_Humd").innerHTML = "NN";
      document.getElementById("ESP32_01_Status_Read_AHT10").innerHTML = "NN";
      document.getElementById("ESP32_01_LTRD").innerHTML = "NN";
      //------------------------------------------------------------
      
      Get_Data("esp32_01");
      
      setInterval(myTimer, 5000);
      
      //------------------------------------------------------------
      function myTimer() {
        Get_Data("esp32_01");
      }
      //------------------------------------------------------------
      
      //------------------------------------------------------------
      function Get_Data(id) {
				if (window.XMLHttpRequest) {
          // code for IE7+, Firefox, Chrome, Opera, Safari
          xmlhttp = new XMLHttpRequest();
        } else {
          // code for IE6, IE5
          xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            const myObj = JSON.parse(this.responseText);
            if (myObj.id == "esp32_01") {
              document.getElementById("ESP32_01_Temp").innerHTML = myObj.temperature;
              document.getElementById("ESP32_01_Humd").innerHTML = myObj.humidity;
              document.getElementById("ESP32_01_Status_Read_AHT10").innerHTML = myObj.status_read_sensor_AHT10;
              document.getElementById("ESP32_01_LTRD").innerHTML = "Time : " + myObj.ls_time + " | Date : " + myObj.ls_date + " (dd-mm-yyyy)";
              if (myObj.LED_01 == "ON") {
                document.getElementById("ESP32_01_TogLED_01").checked = true;
              } else if (myObj.LED_01 == "OFF") {
                document.getElementById("ESP32_01_TogLED_01").checked = false;
              }
              if (myObj.LED_02 == "ON") {
                document.getElementById("ESP32_01_TogLED_02").checked = true;
              } else if (myObj.LED_02 == "OFF") {
                document.getElementById("ESP32_01_TogLED_02").checked = false;
              }
              if (myObj.LED_03 == "ON") {
                document.getElementById("ESP32_01_TogLED_03").checked = true;
              } else if (myObj.LED_03 == "OFF") {
                document.getElementById("ESP32_01_TogLED_03").checked = false;
              }
              if (myObj.LED_04 == "ON") {
                document.getElementById("ESP32_01_TogLED_04").checked = true;
              } else if (myObj.LED_04 == "OFF") {
                document.getElementById("ESP32_01_TogLED_04").checked = false;
              }
              if (myObj.LED_05 == "ON") {
                document.getElementById("ESP32_01_TogLED_05").checked = true;
              } else if (myObj.LED_05 == "OFF") {
                document.getElementById("ESP32_01_TogLED_05").checked = false;
              }
              if (myObj.LED_06 == "ON") {
                document.getElementById("ESP32_01_TogLED_06").checked = true;
              } else if (myObj.LED_06 == "OFF") {
                document.getElementById("ESP32_01_TogLED_06").checked = false;
              }
              if (myObj.LED_07 == "ON") {
                document.getElementById("ESP32_01_TogLED_07").checked = true;
              } else if (myObj.LED_07 == "OFF") {
                document.getElementById("ESP32_01_TogLED_07").checked = false;
              }
              
              if (myObj.LED_08 == "ON") {
                document.getElementById("ESP32_01_TogLED_08").checked = true;
              } else if (myObj.LED_08 == "OFF") {
                document.getElementById("ESP32_01_TogLED_08").checked = false;
              }
              if (myObj.LED_09 == "ON") {
                document.getElementById("ESP32_01_TogLED_09").checked = true;
              } else if (myObj.LED_09 == "OFF") {
                document.getElementById("ESP32_01_TogLED_09").checked = false;
              }
              if (myObj.LED_10 == "ON") {
                document.getElementById("ESP32_01_TogLED_10").checked = true;
              } else if (myObj.LED_10 == "OFF") {
                document.getElementById("ESP32_01_TogLED_10").checked = false;
              }
            }
          }
        };
        xmlhttp.open("POST","getdata.php",true);
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xmlhttp.send("id="+id);
			}

      function GetTogBtnLEDState(togbtnid) {
        if (togbtnid == "ESP32_01_TogLED_01") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Sitting_Room_Light",togbtncheckedsend);
        }
        if (togbtnid == "ESP32_01_TogLED_02") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Kitchen_Light",togbtncheckedsend);
        }

        if (togbtnid == "ESP32_01_TogLED_03") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Bedroom_Light",togbtncheckedsend);
        }
        if (togbtnid == "ESP32_01_TogLED_04") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Bathroom_Light",togbtncheckedsend);
        }

        if (togbtnid == "ESP32_01_TogLED_05") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Garage_Light",togbtncheckedsend);
        }
        if (togbtnid == "ESP32_01_TogLED_06") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Fan",togbtncheckedsend);
        }

        if (togbtnid == "ESP32_01_TogLED_07") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Street_Light",togbtncheckedsend);
          // If "Street Light" in "Toggle" mode is turned on, turn off "Street Light" in "Auto Mode"
      if (togbtnchecked == true) {
        document.getElementById("ESP32_01_TogLED_09").checked = false;
        Update_LEDs("esp32_01", "Street_Light_Automode", "OFF");
      }
        }
        if (togbtnid == "ESP32_01_TogLED_08") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Garage_Door",togbtncheckedsend);
          // If "Garage Door" in "Toggle" mode is turned on, turn off "Garage Door" in "Auto Mode"
      if (togbtnchecked == true) {
        document.getElementById("ESP32_01_TogLED_10").checked = false;
        Update_LEDs("esp32_01", "Garage_Door_Automode", "OFF");
      }
        }

        if (togbtnid == "ESP32_01_TogLED_09") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Street_Light_Automode",togbtncheckedsend);
          // If "Street Light" in "Auto Mode" mode is turned on, turn off "Street Light" in "Toggle"
      if (togbtnchecked == true) {
        document.getElementById("ESP32_01_TogLED_07").checked = false;
        Update_LEDs("esp32_01", "Street_Light", "OFF");
      }
        }
        if (togbtnid == "ESP32_01_TogLED_10") {
          var togbtnchecked = document.getElementById(togbtnid).checked;
          var togbtncheckedsend = "";
          if (togbtnchecked == true) togbtncheckedsend = "ON";
          if (togbtnchecked == false) togbtncheckedsend = "OFF";
          Update_LEDs("esp32_01","Garage_Door_Automode",togbtncheckedsend);
          // If "Street Light" in "Auto Mode" mode is turned on, turn off "Street Light" in "Toggle"
      if (togbtnchecked == true) {
        document.getElementById("ESP32_01_TogLED_08").checked = false;
        Update_LEDs("esp32_01", "Garage_Door", "OFF");
      }
        }

      }
      //------------------------------------------------------------
      
      //------------------------------------------------------------
      function Update_LEDs(id,lednum,ledstate) {
				if (window.XMLHttpRequest) {
          // code for IE7+, Firefox, Chrome, Opera, Safari
          xmlhttp = new XMLHttpRequest();
        } else {
          // code for IE6, IE5
          xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            //document.getElementById("demo").innerHTML = this.responseText;
          }
        }
        xmlhttp.open("POST","updateLEDs.php",true);
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xmlhttp.send("id="+id+"&lednum="+lednum+"&ledstate="+ledstate);
			}
      //------------------------------------------------------------