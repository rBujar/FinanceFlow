<div class="footer-bg bg-primary-darkBlue">
    <div class="footer container mx-auto text-primary-white pt-10 pr-6 pb-16 pl-6 flex flex-col justify-center items-start">
        <div class="footer__logo flex flex-col justify-center items-center gap-7 mb-11 self-center lg:flex-row lg:justify-between lg:self-start lg:w-full lg:mb-[95px]">
            <a href="../index.php"><img src="../src/assets/logo.png" alt=""></a>
            <div class="footer__socials  [&>a>i]:bg-secondary-grey [&>a>i]:rounded-full [&>a>i]:text-xl [&>a>i]:p-1.5 [&>a>i]:transition-all [&>a>i]:duration-200 [&>a>i]:ease-in-out [&>a:hover>i]:bg-primary-blue">
                <a href="#"><i class="icon-instagram"></i></a>
                <a href="#" class="mx-6"><i class="icon-facebook"></i></a>
                <a href="#"><i class="icon-linkedin"></i></a>
            </div>
        </div> 
        <div class="footer__nav flex flex-col justify-center items-start gap-14 lg:flex-row lg:justify-between lg:w-full">
              <div class="footer__menu uppercase w-full lg:max-w-[280px]">

                <p class="pb-7 border-b border-solid border-primary-white mb-7">
                    Menu
                </p>

                <ul class="footer__list grid grid-cols-2 gap-4 sm:grid-cols-6 md:gap-4 lg:grid-cols-2 lg:grid-rows-3 lg:grid-flow-col [&>li]:opacity-80 [&>li]:transition-opacity [&>li:hover]:opacity-100 [&>li]:text-xs lg:[&>li]:text-sm">
                    <li class="footer__listItem">
                        <a href="../index.php">Home</a>
                    </li>

                    <li class="footer__listItem">
                        <a href="../about-us.php">About</a>
                    </li>

                    <li class="footer__listItem">
                        <a href="../pricing.php">Pricing</a>
                    </li>

                    <li class="footer__listItem">
                        <a href="../token.php">Tokens</a>
                    </li>

                    <li class="footer__listItem">
                        <a href="../blog.php">Blog</a>
                    </li>

                    <li class="footer__listItem">
                        <a href="../contact.php">Contact Us</a>
                    </li>
                </ul>
            </div>
            <div class="footer__card flex flex-col justify-center items-center py-11 px-9 bg-secondary-grey border-none outline-none rounded-[40px] gap-5 lg:max-w-[510px]">
            <div class="footer__cardTitle">
                <p class="text-lg uppercase max-w-[250px] sm:max-w-auto mb-5">Download our application</p>
                <p class="text-lg">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed nulla integer</p>
            </div>
            <div class="footer__buttons flex flex-col justify-center items-center gap-4 [&>button]:flex [&>button]:justify-center [&>button]:items-center [&>button]:gap-2 [&>button]:max-w-[275px] [&>button]:py-5 [&>button]:px-18 lg:flex-row lg:[&>button]:px-8">
                <button class="blue-btn"><i class="icon-apple text-[25px]"></i><p class="text-sm text-caps">App store</p></button>
                <button class="blue-btn"><i class="icon-playstore text-[25px]"></i><p class="text-sm text-caps">App store</p></button>
            </div>
        </div>
        </div>       
        <span class="footer__rights text-center mt-7 pt-7 border-t-2 border-solid border-secondary-grey w-full lg:text-left lg:mt-[110px]">All rights reserved</span>
    </div>
    <button class="navigation blue-btn rounded-full hidden items-center justify-center outline-0 border-0 rounded-[50%] w-[40px] h-[40px] fixed pointer right-10 bottom-5">
        <i class="icon-upArrow text-primary-white"></i>
    </button>
</div>
<?php viteEntry('src/js/navigation.js') ?>