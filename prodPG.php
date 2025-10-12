<?php
$data = json_decode($_GET['product']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data->name ?></title>
    <?php include 'tailwind.php'; ?>
    <style>
        
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <header class="h-[90vh]">
        <div class="h-[80vh] grid grid-cols-3">
            <div class="col-span-2 h-[100%]">
                <img class="h-[80%] ml-auto" src="/product_imgs/<?php echo $data->image ?>" alt="">
            </div>
            <div class="col-span-1 p-3">
                <h1 class="text-5xl text-[#142343] font-[Open_Sans] font-bold"><?php echo $data->name ?></h1>
                <p class="text-sm text-gray-400 m-2"><?php echo $data->catch_phrase ?></p>
                <p class="m-3"><span class="font-bold text-xl"><?php echo "Rs." .$data->dprice ?></span><span class="line-through text-gray-400 mx-2 text-sm"><?php echo "Rs." .$data->price ?></span></p>
                <div class="m-3 bg-[#142343] rounded-md p-3 flex justify-between items-center anim">
                    
                    <div class="font-bold text-red-500">hihihi</div>
                    <div class="font-bold text-red-500">hihihi</div>
                    <div class="font-bold text-red-500">hihihi</div>
                </div>
            </div>
        </div>
    </header>
</body>

</html>