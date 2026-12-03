
<?php
// Roll Number: S3F23UBSCS083
// Group Leader: Hijab Zahra
// Group Member: Arooj Fatima

$project1 = "Website Development";
$price1 = 5000;

$project2 = "Event Management System";
$price2 = 8000;

$project3 = "Mobile Application";
$price3 = 10000;

$bookingCharge = 83 * 25;

$total = $price1 + $price2 + $price3;
$grandTotal = $total + $bookingCharge;

$currentDate = date("d-m-Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCP Events - Project Quote</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eaf4ff;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #174a7e;
        }

        p {
            color: #444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #b7cde3;
            padding: 13px;
            text-align: left;
        }

        th {
            background-color: #d7eaff;
            color: #174a7e;
        }

        .total {
            font-weight: bold;
            background-color: #eef6ff;
        }

        .final {
            font-size: 20px;
            font-weight: bold;
            color: #174a7e;
        }

        footer {
            text-align: center;
            margin-top: 25px;
            color: #666;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>UCP Events - Project Quote</h1>

    <p><strong>Roll Number:</strong> S3F23UBSCS083</p>
    <p><strong>Group Leader:</strong> Hijab Zahra</p>
    <p><strong>Group Member:</strong> Arooj Fatima</p>
    <p><strong>Quotation Date:</strong> <?php echo $currentDate; ?></p>

    <h2>Project Details</h2>

    <table>
        <tr>
            <th>Sr. No.</th>
            <th>Project Item</th>
            <th>Price (Rs.)</th>
        </tr>

        <tr>
            <td>1</td>
            <td><?php echo $project1; ?></td>
            <td><?php echo number_format($price1); ?></td>
        </tr>

        <tr>
            <td>2</td>
            <td><?php echo $project2; ?></td>
            <td><?php echo number_format($price2); ?></td>
        </tr>

        <tr>
            <td>3</td>
            <td><?php echo $project3; ?></td>
            <td><?php echo number_format($price3); ?></td>
        </tr>

        <tr class="total">
            <td colspan="2">Total</td>
            <td>Rs. <?php echo number_format($total); ?></td>
        </tr>

        <tr>
            <td colspan="2">Booking / Handling Charge (83 × Rs. 25)</td>
            <td>Rs. <?php echo number_format($bookingCharge); ?></td>
        </tr>

        <tr class="final">
            <td colspan="2">Grand Total</td>
            <td>Rs. <?php echo number_format($grandTotal); ?></td>
        </tr>
    </table>

    <footer>
        <p>UCP Events | IT Society Management Platform</p>
        <p>Discover. Register. Organize. Achieve.</p>
    </footer>

</div>

</body>
</html>
