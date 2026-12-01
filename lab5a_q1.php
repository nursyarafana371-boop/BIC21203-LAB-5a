<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Question 1</title>
</head>
<body>
    <?php
        // (a) Name
        $name = "Nursyarafana Binti Nasaruddin";

        // (b) Matric number
        $matric_number = "AI250176";

        // (c) Course
        $course = "Bachelor of Computer Science with Honours";

        // (d) Year of study
        $year_of_study = "Year 2";

        // (e) Address
        $address = "No. 1, Jalan Bandar Maharani, Taman Ria, 84000 Muar, Johor";
    ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo $matric_number; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo $year_of_study; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td>
        </tr>
    </table>
</body>
</html>
