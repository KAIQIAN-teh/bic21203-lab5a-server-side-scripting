<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>
<body>
    <?php 
        $name = "Teh Kai Qian";
        $matric = "AI240122";
        $course = "Bachelor of Computer Science (Web Technology)";
        $year = "Year 3";
        $address = "123, Jalan Universiti, 86400 Parit Raja, Johor";
    ?>
    <table>
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo $name; ?></td> 
        </tr>
        <tr>
            <td><strong>Matric Number</strong></td>
            <td><?php echo $matric; ?></td> 
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo $course; ?></td> 
        </tr>
        <tr>
            <td><strong>Year of Study</strong></td>
            <td><?php echo $year; ?></td> 
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo $address; ?></td> 
        </tr>
    </table>
</body>
</html>
