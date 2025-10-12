<nav class="h-[10vh] border-b">
        <div class="flex justify-between px-5 py-2 items-center items-center h-[100%]">
            <i class="bi bi-list text-2xl md:hidden hover:border p-0 menu"></i>
            <div class="flex gap-3 items-center">
            <img src="/logo_dark.svg" alt="">
            <ul class="unstyled gap-3 text-gray-700 font-[1px] font-mono h-[100%] text-sm hidden md:flex">
                <li class="hover:underline underline-offset-9"><a href="./index.php">Home</a></li>
                <li class="hover:underline underline-offset-9"><a href="">EarBuds</a></li>
                <li class="hover:underline underline-offset-9"><a href="">SmartWatches</a></li>
                <li class="hover:underline underline-offset-9"><a href="">Projectors</a></li>
                <li class="hover:underline underline-offset-9"><a href="">Accessories</a></li>
                <li class="hover:underline underline-offset-9"><a href="">Support</a></li>
            </ul>
        </div>
        <div class="flex items-center gap-5 text-xl font-extralight">
            <i class="bi bi-search"></i>
            <i class="bi bi-person"></i>
            <i class="bi bi-bag"></i>
        </div>
    </div>
</nav>
<nav class="verticalNav p-3 shadow-xl md:hidden w-fit px-0 hidden">
    <ul class="unstyled text-center p-0">
        <li class="font-mono font-gray-700 font-[5px] hover:border-b hover:border-t p-3 hover:shadow-lg"><a href="./index.php">Home</a></li>
        <li class="font-mono font-gray-700 font-[5px] hover:border-b hover:border-t p-3 hover:shadow-lg"><a href="">EarBuds</a></li>
        <li class="font-mono font-gray-700 font-[5px] hover:border-b hover:border-t p-3 hover:shadow-lg"><a href="">SmartWatches</a></li>
        <li class="font-mono font-gray-700 font-[5px] hover:border-b hover:border-t p-3 hover:shadow-lg"><a href="">Projectors</a></li>
        <li class="font-mono font-gray-700 font-[5px] hover:border-b hover:border-t p-3 hover:shadow-lg"><a href="">Accessories</a></li>
        <li class="font-mono font-gray-700 font-[5px] hover:border-b hover:border-t p-3 hover:shadow-lg"><a href="">Support</a></li>
    </ul>
</nav>



<script>
    $('.menu').on('click', function() {
        $('.verticalNav').toggleClass('hidden');
    });
</script>
