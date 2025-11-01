<?php
  require 'database.php';
  
  //---------------------------------------- Condition to check that POST value is not empty.
  if (!empty($_POST)) {
    //........................................ keep track POST values
    $id = $_POST['id'];
    $temperature = $_POST['temperature'];
    $humidity = $_POST['humidity'];
    $status_read_sensor_AHT10 = $_POST['status_read_sensor_AHT10'];
    $led_01 = $_POST['led_01'];
    $led_02 = $_POST['led_02'];
    $led_03 = $_POST['led_03'];
    $led_04 = $_POST['led_04'];
    $led_05 = $_POST['led_05'];
    $led_06 = $_POST['led_06'];
    $led_07 = $_POST['led_07'];
    $led_08 = $_POST['led_08'];
    $led_09 = $_POST['led_09'];
    $led_10 = $_POST['led_10'];



    // $streetLightValue = $_POST['streetLightValue'];
    // $streetLightAutoMode = $_POST['streetLightAutoMode'];
    // $garageDoorValue = $_POST['garageDoorValue'];
    // $garageDoorAutoMode = $_POST['garageDoorAutoMode'];
    //........................................
    
    //........................................ Get the time and date.
    date_default_timezone_set("Asia/Katmandu"); // Look here for your timezone : https://www.php.net/manual/en/timezones.php
    $tm = date("H:i:s");
    $dt = date("Y-m-d");
    //........................................
    
    //........................................ Updating the data in the table.
    $pdo = Database::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // replace_with_your_table_name, on this project I use the table name 'esp32_table_AHT10_leds_update'.
    // This table is used to store AHT10 sensor data updated by ESP32. 
    // This table is also used to store the state of the LEDs, the state of the LEDs is controlled from the "home.php" page. 
    // This table is operated with the "UPDATE" command, so this table will only contain one row.
    $sql = "UPDATE esp32_table_aht10_leds_update SET temperature = ?, humidity = ?, status_read_sensor_AHT10 = ?, time = ?, date = ? WHERE id = ?";
    $q = $pdo->prepare($sql);
    $q->execute(array($temperature,$humidity,$status_read_sensor_AHT10,$tm,$dt,$id));
    Database::disconnect();
    //........................................ 
    
    //........................................ Entering data into a table.
    $id_key;
    $board = $_POST['id'];
    $found_empty = false;
    
    $pdo = Database::connect();
    
    //:::::::: Process to check if "id" is already in use.
    while ($found_empty == false) {
      $id_key = generate_string_id(10);
      // replace_with_your_table_name, on this project I use the table name 'esp32_table_AHT10_leds_record'.
      // This table is used to store and record AHT10 sensor data updated by ESP32. 
      // This table is also used to store and record the state of the LEDs, the state of the LEDs is controlled from the "home.php" page. 
      // This table is operated with the "INSERT" command, so this table will contain many rows.
      // Before saving and recording data in this table, the "id" will be checked first, to ensure that the "id" that has been created has not been used in the table.
      $sql = 'SELECT * FROM esp32_table_aht10_leds_record WHERE id="' . $id_key . '"';
      $q = $pdo->prepare($sql);
      $q->execute();
      
      if (!$data = $q->fetch()) {
        $found_empty = true;
      }
    }
    //::::::::
    
    //:::::::: The process of entering data into a table.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // replace_with_your_table_name, on this project I use the table name 'esp32_table_AHT10_leds_record'.
    // This table is used to store and record AHT10 sensor data updated by ESP32. 
    // This table is also used to store and record the state of the LEDs, the state of the LEDs is controlled from the "home.php" page. 
    // This table is operated with the "INSERT" command, so this table will contain many rows.
		$sql = "INSERT INTO esp32_table_aht10_leds_record (id,board,temperature,humidity,status_read_sensor_AHT10,Sitting_Room_Light,Kitchen_Light,Bedroom_Light,Bathroom_Light,Garage_Light,Fan,Street_Light,Garage_Door,Street_Light_Automode,Garage_Door_Automode,time,date) values(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$q = $pdo->prepare($sql);
		$q->execute(array($id_key,$board,$temperature,$humidity,$status_read_sensor_AHT10,$led_01,$led_02,$led_03,$led_04,$led_05,$led_06,$led_07,$led_08,$led_09,$led_10,$tm,$dt));
    //::::::::
    
    Database::disconnect();
    //........................................ 
  }
  //---------------------------------------- 
  
  //---------------------------------------- Function to create "id" based on numbers and characters.
  function generate_string_id($strength = 16) {
    $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $input_length = strlen($permitted_chars);
    $random_string = '';
    for($i = 0; $i < $strength; $i++) {
      $random_character = $permitted_chars[mt_rand(0, $input_length - 1)];
      $random_string .= $random_character;
    }
    return $random_string;
  }
  //---------------------------------------- 
?>