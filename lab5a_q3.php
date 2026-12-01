<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Question 3</title>
</head>
<body>
    <?php
        // Function for calculating the area of rectangle
        function calculateArea($width, $length) {
            $area = $width * $length;
            return $area;
        }

        // Initiate the value of width and length
        $width = 4;
        $length = 2;

        // Call the function and store the return value
        $result = calculateArea($width, $length);
    ?>

    <p><strong>The area of a rectangle with a width of <?php echo $width; ?> and 
    <?php echo $length; ?> is <?php echo $result; ?></strong></p>
</body>
</html>