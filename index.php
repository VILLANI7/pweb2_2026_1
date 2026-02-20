<?php
require __DIR__ . '/vendor/autoload.php';

use StaticKidz\BedcaAPI\BedcaClient;

$client = new BedcaClient();
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Bedca API Test</title>
    <link rel="icon" href="https://phpsandbox.io/assets/img/brand/phpsandbox.png">
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,400;0,500;0,531;0,600;0,700;0,800;0,900;1,400;1,500;1,531;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://unpkg.com/tailwindcss@^1.0/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
<div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Bedca API Test </h1>
        <div class="border rounded-md bg-white shadow-md p-4">
            <ul class="flex flex-col">
                <?php
                $foodGroups = $client->getFoodGroups();
                foreach ($foodGroups->food as $foodGroup)
                {
                    $foods = $client->getFoodsInGroup($foodGroup->fg_id);
                    echo '<li class="px-4 py-2"><strong>' . $foodGroup->fg_ori_name . '</strong>';
                    echo '<ul class="flex flex-col">';
                    foreach ($foods->food as $food)
                    {
                        echo '<li class="px-4 py-2 border-b">• ' . $food->f_ori_name . '</li>';
                    }
                    echo '</ul>';
                    echo '</li>';
                }
                ?>
            </ul>
        </div>
    </div>
</body>
</html>