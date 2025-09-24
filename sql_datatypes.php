<?php
include 'db-connect.php'; // Your database connection

// Check if connection is established
if ($conn === null) {
    die("Database connection is not established.");
}
      
    //    | Column           | Type          | Bytes | Example      | Explanation                       |
//| ---------------- | ------------- | ----- | ------------ | --------------------------------- |
//| `tiny_int_col`   | TINYINT       | 1     | `1`          | Very small integer, 1 byte        |  ages
//| `small_int_col`  | SMALLINT      | 2     | `100`        | Small integer, 2 bytes            |Number of items in a small store: 1200
//| `medium_int_col` | MEDIUMINT     | 3     | `10000`      | Medium integer, 3 bytes           |Number of views on a popular blog: 1000000
//| `int_col`        | INT           | 4     | `100000`     | Standard integer, 4 bytes         |User ID: 100001
//| `big_int_col`    | BIGINT        | 8     | `1000000000` | Large integer, 8 bytes            |Bank account balance in cents: 1000000000
//| `decimal_col`    | DECIMAL(10,2) | \~5   | `1234.56`    | Fixed-point number, exact storage |Price of a product: 1234.56
//| `float_col`      | FLOAT         | 4     | `3.14`       | Approximate decimal, 4 bytes      |Temperature measurement: 36.6
//| `double_col`     | DOUBLE        | 8     | `3.141592`   | More precise decimal, 8 bytes     |Pi value for calculation: 3.1415926535

//| Column        | Type        | Bytes       | Example                   | Explanation                                                  |
//| ------------- | ----------- | ----------- | ------------------------- | ------------------------------------------------------------ |
//| `char_col`    | CHAR(5)     | 5           | `'abc'`                   | Fixed length, padded with spaces → `'abc  '`                 |Country code: 'IND'
//| `varchar_col` | VARCHAR(50) | 3 + 11 = 14 | `'Hello World'`           | Length of string + 1 byte for length. Can be up to 50 chars  |Name of a person: 'John Doe
//| `text_col`    | TEXT        | 2 + 22 = 24 | `'This is a TEXT column'` | Length prefix (2 bytes) + data. Can store up to 65,535 chars |Blog post content: 'This is a long article about PHP...'

//| Column     | Type                                | Bytes | Example     | Explanation                              |
//| ---------- | ----------------------------------- | ----- | ----------- | ---------------------------------------- |
//| `enum_col` | ENUM('Option1','Option2','Option3') | 1     | `'Option2'` | Stores as index 2 internally (1 byte)    |User role: 'Admin'
//| `set_col`  | SET('A','B','C','D')                | 1     | `'A,B'`     | Stores as bitmask → 2 bits set in 1 byte |Selected features: 'A,C'

//| Column          | Type      | Bytes | Example                 | Explanation                                    |
//| --------------- | --------- | ----- | ----------------------- | ---------------------------------------------- |
//| `date_col`      | DATE      | 3     | `'2025-09-24'`          | Stores YYYY-MM-DD                              |Birthday: '1995-09-24'
//| `datetime_col`  | DATETIME  | 8     | `'2025-09-24 12:30:00'` | Stores full date + time                        |Event schedule: '2025-09-24 12:30:00'
//| `timestamp_col` | TIMESTAMP | 4     | `'2025-09-24 12:30:00'` | Auto-updates if not set, UTC stored internally |Last login time: '2025-09-24 12:30:00'
//| `time_col`      | TIME      | 3     | `'15:45:00'`            | Stores time only                               |Office start time: '09:00:00'
//| `year_col`      | YEAR      | 1     | `2025`                  | Stores 4-digit year                            |Graduation year: 2025

//| Column     | Type       | Bytes | Example | Explanation                                                  |
//| ---------- | ---------- | ----- | ------- | ------------------------------------------------------------ |
//| `bool_col` | TINYINT(1) | 1     | `1`     | MySQL uses 1 byte to store boolean (`1` = true, `0` = false) |Is user active? 1 (true)


//| Column     | Type | Bytes       | Example            | Explanation                                          |
//| ---------- | ---- | ----------- | ------------------ | ---------------------------------------------------- |
//| `blob_col` | BLOB | 2 + 14 = 16 | `'BinaryDataHere'` | Stores binary data. 2 bytes for length + actual data |Profile picture file



$create_table = "
CREATE TABLE IF NOT EXISTS data_types_demo (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tiny_int_col TINYINT,   
    small_int_col SMALLINT,
    medium_int_col MEDIUMINT,
    int_col INT,
    big_int_col BIGINT,
    decimal_col DECIMAL(10,2),
    float_col FLOAT,
    double_col DOUBLE,
    char_col CHAR(5),
    varchar_col VARCHAR(50),
    text_col TEXT,
    enum_col ENUM('Option1','Option2','Option3'),
    set_col SET('A','B','C','D'),
    date_col DATE,
    datetime_col DATETIME,
    timestamp_col TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    time_col TIME,
    year_col YEAR,
    bool_col TINYINT(1),
    blob_col BLOB
)";
$conn->query($create_table);

//echo $conn->query($create_table);   return the integer (1)

// 2. Insert sample data
$insert_data = "
INSERT INTO data_types_demo 
(tiny_int_col, small_int_col, medium_int_col, int_col, big_int_col, decimal_col, float_col, double_col, char_col, varchar_col, text_col, enum_col, set_col, date_col, datetime_col, time_col, year_col, bool_col, blob_col)
VALUES
(1, 100, 10000, 100000, 1000000000, 1234.56, 3.14, 3.141592, 'abc', 'Hello World', 'This is a TEXT column', 'Option2', 'A,B', '2025-09-24', '2025-09-24 12:30:00', '15:45:00', 2025, 1, 'BinaryDataHere')
";

$conn->query($insert_data);

//echo $conn->query($insert_data); // return the integer (1)



// 3. Fetch and display data
$result = $conn->query("SELECT * FROM data_types_demo");



if ($result!== false && $result->num_rows > 0) {    //explicitly checks that the query did not fail.

   //echo $result->num_rows; 
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
        <th>ID</th><th>TINYINT</th><th>SMALLINT</th><th>MEDIUMINT</th><th>INT</th><th>BIGINT</th>
        <th>DECIMAL</th><th>FLOAT</th><th>DOUBLE</th><th>CHAR</th><th>VARCHAR</th><th>TEXT</th>
        <th>ENUM</th><th>SET</th><th>DATE</th><th>DATETIME</th><th>TIME</th><th>YEAR</th>
        <th>BOOLEAN</th><th>BLOB</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        
        echo "<tr>
            <td>".(isset($row['id']) ? $row['id'] : 'N/A')."</td>
            <td>".(isset($row['tiny_int_col']) ? $row['tiny_int_col'] : 'N/A')."</td>
            <td>".(isset($row['small_int_col']) ? $row['small_int_col'] : 'N/A')."</td>
            <td>".(isset($row['medium_int_col']) ? $row['medium_int_col'] : 'N/A')."</td>
            <td>".(isset($row['int_col']) ? $row['int_col'] : 'N/A')."</td>
            <td>".(isset($row['big_int_col']) ? $row['big_int_col'] : 'N/A')."</td>
            <td>".(isset($row['decimal_col']) ? $row['decimal_col'] : 'N/A')."</td>
            <td>".(isset($row['float_col']) ? $row['float_col'] : 'N/A')."</td>
            <td>".(isset($row['double_col']) ? $row['double_col'] : 'N/A')."</td>
            <td>".(isset($row['char_col']) ? $row['char_col'] : 'N/A')."</td>
            <td>".(isset($row['varchar_col']) ? $row['varchar_col'] : 'N/A')."</td>
            <td>".(isset($row['text_col']) ? $row['text_col'] : 'N/A')."</td>
            <td>".(isset($row['enum_col']) ? $row['enum_col'] : 'N/A')."</td>
            <td>".(isset($row['set_col']) ? $row['set_col'] : 'N/A')."</td>
            <td>".(isset($row['date_col']) ? $row['date_col'] : 'N/A')."</td>
            <td>".(isset($row['datetime_col']) ? $row['datetime_col'] : 'N/A')."</td>
            <td>".(isset($row['time_col']) ? $row['time_col'] : 'N/A')."</td>
            <td>".(isset($row['year_col']) ? $row['year_col'] : 'N/A')."</td>
            <td>".(isset($row['bool_col']) ? $row['bool_col'] : 'N/A')."</td>
            <td>".(isset($row['blob_col']) ? $row['blob_col'] : 'N/A')."</td>
        </tr>";
    }
    echo "</table>";
} else {
    echo "No data found or query failed.";
}

$conn->close();
?>
