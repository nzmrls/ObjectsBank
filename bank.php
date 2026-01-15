<?php
include 'class/Account.php';
include 'class/Customer.php';

$accounts = [
    new Account(20489446, "Checking", -200),
    new Account(20148896, "Savings", 3800),
    new Account(30987712, "Salary", 12500),
    new Account(45571235, "Business", 50000)
];

$customer = new Customer("Enzo", "Morales", $accounts);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width-device-width, initial-scale=1">
    <link rel="stylesheet" href="css/styles.css">
    <title>WEB BANK</title>
</head>
<body>

<div class="container">
    <img src="bank.png" class="logo" alt="Bank Logo">

    <h2>NAME: <span><?php echo $customer->getFullName(); ?></span></h2>

    <table>
        <tr>
            <th>ACCOUNT NUMBER</th>
            <th>ACCOUNT TYPE</th>
            <th>BALANCE</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?php echo $account->accountNumber; ?></td>
            <td><?php echo $account->accountType; ?></td>

            <?php if ($account->balance >= 0): ?>
                <td class="credit">PHP <?php echo $account->balance; ?></td>
            <?php else: ?>
                <td class="overdrawn">PHP <?php echo $account->balance; ?></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php include 'includes/footer.php';?>
</body>
</html>
