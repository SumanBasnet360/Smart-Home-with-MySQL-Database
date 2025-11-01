<?php
  include 'database.php';
  
  //---------------------------------------- Condition to check that POST value is not empty.
  if (!empty($_POST)) {
    // keep track post values
    $id = $_POST['id'];
    
    $myObj = (object)array();
    
    //........................................ 
    $pdo = Database::connect();
    // replace_with_your_table_name, on this project I use the table name 'esp32_table_AHT10_leds_update'.
    // This table is used to store AHT10 sensor data updated by ESP32. 
    // This table is also used to store the state of the LEDs, the state of the LEDs is controlled from the "home.php" page. 
    // To store data, this table is operated with the "UPDATE" command, so this table contains only one row.
    $sql = 'SELECT * FROM esp32_table_aht10_leds_update WHERE id="' . $id . '"';
    foreach ($pdo->query($sql) as $row) {
      $date = date_create($row['date']);
      $dateFormat = date_format($date,"d-m-Y");
      
      $myObj->id = $row['id'];
      $myObj->temperature = $row['temperature'];
      $myObj->humidity = $row['humidity'];
      $myObj->status_read_sensor_AHT10 = $row['status_read_sensor_AHT10'];
      $myObj->LED_01 = $row['Sitting_Room_Light'];
      $myObj->LED_02 = $row['Kitchen_Light'];
      $myObj->LED_03 = $row['Bedroom_Light'];
      $myObj->LED_04 = $row['Bathroom_Light'];
      $myObj->LED_05 = $row['Garage_Light'];
      $myObj->LED_06 = $row['Fan'];
      $myObj->LED_07 = $row['Street_Light'];
      $myObj->LED_08 = $row['Garage_Door'];
      $myObj->LED_09 = $row['Street_light_Automode'];
      $myObj->LED_10 = $row['Garage_Door_Automode'];
      $myObj->ls_time = $row['time'];
      $myObj->ls_date = $dateFormat;
      
      $myJSON = json_encode($myObj);
      
      echo $myJSON;
    }
    Database::disconnect();
    //........................................ 
  }
  //---------------------------------------- 
?>