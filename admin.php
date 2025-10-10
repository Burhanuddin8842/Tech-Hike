<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./download.png" type="image/png">
    <title>TechHike Admin</title>
    <style>
        .side-nav{
            background-color: #334E79;
            height: 100vh;
        }
        .up{
            background-color: #334E79;
            color: white;
        }
    </style>
    <?php include './tailwind.php' ?>
</head>
<body>
    <div class="grid grid-cols-4">
        
        <div class="col-span-1 shadow-lg side-nav h-[100vh]">
            <div class="text-center flex items-center justify-center gap-2 up">
        <img src="./logo_long.avif" alt="TechHike Logo" class="logo_dark" style="height: 40px;"><h1 class="text-2xl font-semibold d-inline my-1">Admin</h1>
    </div>
            <ul class="unstyled">
                <li class="text-center hover:bg-[#A9BCD0] font-bold text-lg p-5">
                    <a href="admin.php" class="text-white d-block p-3 text-center hover:text-blue-500">Dashboard</a>
                </li>
                <li class="text-center hover:bg-[#A9BCD0] font-bold text-lg p-5">
                    <a href="admin.php" class="text-white d-block p-3 text-center hover:text-blue-500">Products</a>
                </li>
                <li class="text-center hover:bg-[#A9BCD0] font-bold text-lg p-5">
                    <a href="admin.php" class="text-white d-block p-3 text-center hover:text-blue-500">Categories</a>
                </li>
                <li class="text-center hover:bg-[#A9BCD0] font-bold text-lg p-5">
                    <a href="admin.php" class="text-white d-block p-3 text-center hover:text-blue-500">Users</a>
                </li>
                <li class="text-center hover:bg-[#A9BCD0] font-bold text-lg p-5">
                    <a href="admin.php" class="text-white d-block p-3 text-center hover:text-blue-500">Orders</a>
                </li>
            </ul>
        </div>
        <div class="col-span-3">
            
                <h1 class="text-center text-3xl font-mono underline overline font-bold">Add a Product</h1>
                <form action="admin-data.php" method="post" enctype="multipart/form-data" class="p-5">
                    <div class="mb-4">
                        <label for="product_name" class="block font-bold mb-2">Product Name:</label>
                        <input type="text" id="product_name" name="product_name" class="w-full p-2 border border-gray-300 rounded accent-inherit
" required>
            </div>
                    <div class="mb-4">
                        <label for="product_discription" class="block font-bold mb-2">Product Dscription:</label>
                        <textarea id="product_description" name="product_discription" class="w-full p-2 border border-gray-300 rounded accent-inherit
" required rows="10">
</textarea>
            </div>
            <div class="mb-4">
                <label for="product_catch_phrase" class="block font-bold mb-2">Product catch_phrase:</label>
                        <input type="text" id="product_catch_phrase" name="product_catch_phrase" class="w-full p-2 border border-gray-300 rounded accent-inherit
" required>
            </div>
            <div class="mb-4">
                        <label for="product_color" class="block font-bold mb-2">Product Color:</label>
                        <input type="color" id="product_color" name="product_color" class="w-full h-[30px] p-1 border border-gray-300 rounded accent-inherit
" required>
            </div>
            <div class="grid grid-cols-2">
                <div class="mb-4 col-span-1">
                        <label for="product_dprice" class="block font-bold mb-2">Product Price:</label>
                        <input type="number" id="product_price" name="product_price" class="w-full h-[30px] p-1 border border-gray-300 rounded accent-inherit
" required>
            </div>
                <div class="mb-4 col-span-1">
                        <label for="product_dprice" class="block font-bold mb-2">Product Discounted Price:</label>
                        <input type="number" id="product_dprice" name="product_dprice" class="w-full h-[30px] p-1 border border-gray-300 rounded accent-inherit
                        " required>
            </div>
            </div>
        <div>

            <label for="file" class="px-5 bg-gray-200 p-3 rounded-lg">
                <input type="file" name="file" id="file" class="hidden w-full" required>
                <span>Addd Product Image:</span>
                <i class="bi bi-image text-xl"></i>
            </label>
            <input type="submit" value="Add Product" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 cursor-pointer float-right">
        </form>
    </div>
        </div>
        </div>
</body>
</html>