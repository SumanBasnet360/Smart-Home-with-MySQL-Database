<!DOCTYPE HTML>
<html>
  <head>
    <title>ESP32 WITH MYSQL DATABASE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="recordtable_styles.css">
  </head>
  
  <body>
    <script src='recordtable_scripts.js'></script>
    <div class="topnav">
      <h3>ESP32_01 RECORD DATA TABLE</h3>
    </div>
    
    <br>
    
    
    
    <table class="styled-table" id= "table_id">
      <thead>
        <tr>
          <th>NO</th>
          <th>ID</th>
          <th>BOARD</th>
          <th>TEMPERATURE (°C)</th>
          <th>HUMIDITY (%)</th>
          <th>AHT10 STATUS</th>
          <th>Sitting Room Light</th>
          <th>Kitchen Light</th>
          <th>Bedroom Light</th>
          <th>Bathroom Light</th>
          <th>Garage Light</th>
          <th>Fan</th>
          <th>Street Light</th>
          <th>Garage Door</th>
          <th>Street Light Automode</th>
          <th>Garage Door Automode</th>
          <th>TIME</th>
          <th>DATE</th>
        </tr>
      </thead>
      <tbody id="tbody_table_record">
        <?php
          include 'database.php';
          $num = 0;
          //------------------------------------------------------------ The process for displaying a record table containing the AHT10 sensor data and the state of the LEDs.
          $pdo = Database::connect();
          // replace_with_your_table_name, on this project I use the table name 'esp32_table_AHT10_leds_record'.
          // This table is used to store and record AHT10 sensor data updated by ESP32. 
          // This table is also used to store and record the state of the LEDs, the state of the LEDs is controlled from the "home.php" page. 
          // To store data, this table is operated with the "INSERT" command, so this table will contain many rows.
          $sql = 'SELECT * FROM esp32_table_aht10_leds_record ORDER BY date, time';
          foreach ($pdo->query($sql) as $row) {
            $date = date_create($row['date']);
            $dateFormat = date_format($date,"d-m-Y");
            $num++;
            echo '<tr>';
            echo '<td>'. $num . '</td>';
            echo '<td class="bdr">'. $row['id'] . '</td>';
            echo '<td class="bdr">'. $row['board'] . '</td>';
            echo '<td class="bdr">'. $row['temperature'] . '</td>';
            echo '<td class="bdr">'. $row['humidity'] . '</td>';
            echo '<td class="bdr">'. $row['status_read_sensor_AHT10'] . '</td>';
            echo '<td class="bdr">'. $row['Sitting_Room_Light'] . '</td>';
            echo '<td class="bdr">'. $row['Kitchen_Light'] . '</td>';
            echo '<td class="bdr">'. $row['Bedroom_Light'] . '</td>';
            echo '<td class="bdr">'. $row['Bathroom_Light'] . '</td>';
            echo '<td class="bdr">'. $row['Garage_Light'] . '</td>';
            echo '<td class="bdr">'. $row['Fan'] . '</td>';
            echo '<td class="bdr">'. $row['Street_Light'] . '</td>';
            echo '<td class="bdr">'. $row['Garage_Door'] . '</td>';
            echo '<td class="bdr">'. $row['Street_Light_Automode'] . '</td>';
            echo '<td class="bdr">'. $row['Garage_Door_Automode'] . '</td>';
            echo '<td class="bdr">'. $row['time'] . '</td>';
            echo '<td>'. $dateFormat . '</td>';
            echo '</tr>';
          }
          Database::disconnect();
          //------------------------------------------------------------
        ?>
      </tbody>
    </table>
    
    <br>
    
    <div class="btn-group">
      <button class="button" id="btn_prev" onclick="prevPage()">Prev</button>
      <button class="button" id="btn_next" onclick="nextPage()">Next</button>
      <div style="display: inline-block; position:relative; border: 0px solid #e3e3e3; float: center; margin-left: 2px;;">
        <p style="position:relative; font-size: 14px;"> Table : <span id="page"></span></p>
      </div>
      <select name="number_of_rows" id="number_of_rows">
        <option value="100">10</option>
        <option value="25">25</option>
        <option value="50">50</option>
        <option value="100">100</option>
      </select>
      <button class="button" id="btn_apply" onclick="apply_Number_of_Rows()">Apply</button>
    </div>

    <br>
  </body>
</html>