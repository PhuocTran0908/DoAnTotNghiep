<!DOCTYPE html>
<html class="html css_verticalspacer mdl-js" lang="en-US">

<head>
    <link rel="icon" href="">
    <meta http-equiv="Content-type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<style>
    .main-content {
        margin-top: 100px;
    }

    @media (min-width: 1201px) {
        .funfact {
            width: 277.5px !important;
        }

        .funfact:nth-child(1) {
            left: -585px !important;
        }

        .funfact:nth-child(2) {
            left: -285px !important;
        }

        .funfact:nth-child(3) {
            left: 0px !important;
        }

        .funfact:nth-child(4) {
            left: 285px !important;
        }
    }

    .thumb-review {
        position: absolute;
        left: 205px;
        top: -10px;
    }

    .thumb-review img {
        width: 70px;
        height: auto;
        border-radius: 9999px;
    }
</style>

<body class="initialized" data-whatinput="mouse">

    <?php
    include 'component/header.php';
    include 'component/menu.php';
    ?>
    <div id="content-main">
        <!-- <div class="clearfix grpelem" id="ppu21500"> -->
        <section class="banner-section">
            <div class="clearfix colelem" id="pu1939">

                <div class="museBGSize grpelem shared_content" id="u1939" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u1939_content">
                    <!-- simple frame -->
                </div>
                <div class="clearfix grpelem shared_content" id="pu4788-4" data-content-guid="pu4788-4_content">

                    <div class="h1 clearfix colelem shared_content" id="u4788-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u4788-4_content">

                        <h1 id="u4788-2">Japanese Restaurant</h1>
                    </div>
                    <div class="text-1 clearfix colelem shared_content" id="u4796-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u4796-4_content">

                        <p id="u4796-2">We try to show you all the variety of Japanese cuisine and its current trends.</p>
                    </div>
                    <a class="nonblock nontext anim_swing transition museBGSize clearfix colelem shared_content" id="u4804-4" data-savepage-href="index.html#reservation" href="#reservation" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u4804-4_content">

                        <p class="button-1" id="u4804-2">Book a table</p>
                    </a>
                </div>
                <div class="museBGSize grpelem shared_content" id="u4836" data-sizepolicy="fluidWidth" data-pintopage="page_fixedCenter" data-content-guid="u4836_content">
                    <!-- simple frame -->
                </div>
            </div>
        </section>


        <section class="reservation">
            <a class="anchor_item colelem shared_content" id="reservation" data-sizepolicy="fixed" data-pintopage="page_fluidx" data-content-guid="reservation_content"></a>
            <div class="clearfix colelem" id="pu20564">

                <div class="clearfix grpelem" id="u20564">

                    <div class="clip_frame grpelem" id="u8314" data-sizepolicy="fixed" data-pintopage="page_fluidx">
                        <!-- image -->
                        <img class="block" id="u8314_img" alt="" width="200" height="83" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_200.png?crc=79709784" data-savepage-src="images/sakura_200.png?crc=79709784" src="data:image/png;base64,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">
                    </div>
                    <div class="clip_frame grpelem" id="u8334" data-sizepolicy="fixed" data-pintopage="page_fluidx">
                        <!-- image -->
                        <img class="block" id="u8334_img" alt="" width="255" height="106" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_255.png?crc=142660440" data-savepage-src="images/sakura_255.png?crc=142660440" src="data:image/png;base64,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">
                    </div>
                </div>
                <div class="h2 clearfix grpelem shared_content" id="u7885-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u7885-4_content">

                    <h2 id="u7885-2">Đặt bàn</h2>
                </div>
                <form class="form-grp clearfix grpelem" id="widgetu7903" method="post" enctype="multipart/form-data" action="scripts/form-u7903.php" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                    <!-- none box -->
                    <div class="fld-grp clearfix grpelem empty" id="widgetu7911" data-required="true" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u7913-4" for="widgetu7911_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u7913-4_0_content">Name:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem" id="u7912-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input class="wrapped-input shared_content" type="text" spellcheck="false" placeholder="Name" id="widgetu7911_input" name="custom_U7911" tabindex="1" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="widgetu7911_input_content" value=""><label class="wrapped-input fld-prompt" id="widgetu7911_prompt" for="widgetu7911_input"><span class="actAsPara shared_content" data-content-guid="widgetu7911_prompt_0_content">Name</span></label>
                        </span>
                    </div>
                    <div class="clearfix grpelem" id="u7906-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <p class="shared_content" data-content-guid="u7906-4_0_content">Submitting Form...</p>
                    </div>
                    <div class="clearfix grpelem" id="u7915-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <p class="shared_content" data-content-guid="u7915-4_0_content">The server encountered an error.</p>
                    </div>
                    <div class="clearfix grpelem" id="u7905-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <p class="shared_content" data-content-guid="u7905-4_0_content">Form received.</p>
                    </div>
                    <button class="submit-btn NoWrap museBGSize transition button-1 clearfix grpelem" id="u7904-4" type="submit" value="Submit" tabindex="6" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <div style="margin-top:-32px;height:32px;" class="shared_content" data-content-guid="u7904-4_0_content">
                            <p>Submit</p>
                        </div>
                    </button>
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8040" data-required="true" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8042-4" for="widgetu8040_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8042-4_0_content">Cell
                                Phone:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem" id="u8043-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input class="wrapped-input shared_content" type="tel" spellcheck="false" placeholder="Phone" id="widgetu8040_input" name="custom_U8040" tabindex="2" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="widgetu8040_input_content" value=""><label class="wrapped-input fld-prompt" id="widgetu8040_prompt" for="widgetu8040_input"><span class="actAsPara shared_content" data-content-guid="widgetu8040_prompt_0_content">Phone</span></label>
                        </span>
                    </div>
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8097" data-required="true" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8099-4" for="widgetu8097_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8099-4_0_content">Guests:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem" id="u8100-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input class="wrapped-input shared_content" type="text" id="widgetu8097_input" placeholder="Guests" name="custom_U8097" tabindex="3" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="widgetu8097_input_content" value=""><label class="wrapped-input fld-prompt" id="widgetu8097_prompt" for="widgetu8097_input"><span class="actAsPara shared_content" data-content-guid="widgetu8097_prompt_0_content">Guests</span></label>
                        </span>
                    </div>
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8149" data-required="true" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8151-4" for="widgetu8149_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8151-4_0_content">Date:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem" id="u8152-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input class="wrapped-input shared_content" type="text" id="widgetu8149_input" placeholder="Date" name="custom_U8149" tabindex="4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="widgetu8149_input_content" value=""><label class="wrapped-input fld-prompt" id="widgetu8149_prompt" for="widgetu8149_input"><span class="actAsPara shared_content" data-content-guid="widgetu8149_prompt_0_content">Date</span></label>
                        </span>
                    </div>
                    <div class="fld-grp clearfix grpelem empty" id="widgetu8225" data-required="true" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                        <!-- none box -->
                        <label class="fld-label actAsDiv text-2 clearfix grpelem" id="u8228-4" for="widgetu8225_input" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <span class="actAsPara shared_content" data-content-guid="u8228-4_0_content">Time:</span>
                        </label>
                        <span class="fld-input NoWrap actAsDiv museBGSize transition text-2 clearfix grpelem" id="u8226-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                            <input class="wrapped-input shared_content" type="text" id="widgetu8225_input" placeholder="Time" name="custom_U8225" tabindex="5" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="widgetu8225_input_content" value=""><label class="wrapped-input fld-prompt" id="widgetu8225_prompt" for="widgetu8225_input"><span class="actAsPara shared_content" data-content-guid="widgetu8225_prompt_0_content">Time</span></label>
                        </span>
                    </div>
                </form>
            </div>
        </section>

        <section class="statistic">
            <div class="clearfix colelem shared_content" id="pu4923" data-content-guid="pu4923_content">

                <div class="funfact clearfix grpelem shared_content" id="u4923" data-content-guid="u4923_content">

                    <div class="clearfix colelem" id="u4915">

                        <div class="museBGSize clearfix grpelem" id="u4876">

                            <div class="museBGSize grpelem" id="u4891" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="h4 clearfix colelem" id="u4907-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                        <h4>Authentic Cuisine</h4>
                    </div>
                </div>
                <div class="funfact clearfix grpelem shared_content" id="u4939" data-content-guid="u4939_content">

                    <div class="clearfix colelem" id="u4941">

                        <div class="museBGSize clearfix grpelem" id="u4942">

                            <div class="museBGSize grpelem" id="u4943" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="h4 clearfix colelem" id="u4940-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                        <h4>Fresh Products</h4>
                    </div>
                </div>
                <div class="funfact clearfix grpelem shared_content" id="u5017" data-content-guid="u5017_content">

                    <div class="clearfix colelem" id="u5018">

                        <div class="museBGSize clearfix grpelem" id="u5020">

                            <div class="museBGSize grpelem" id="u5019" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="h4 clearfix colelem" id="u5021-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                        <h4>Home Delivery</h4>
                    </div>
                </div>
                <div class="funfact clearfix grpelem shared_content" id="u5017" data-content-guid="u5017_content">

                    <div class="clearfix colelem" id="u5018">

                        <div class="museBGSize clearfix grpelem" id="u5020">

                            <div class="museBGSize grpelem" id="u5019" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="h4 clearfix colelem" id="u5021-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                        <h4>Home Delivery</h4>
                    </div>
                </div>
            </div>
        </section>

        <section class="product" may-be-section-class-service="">
            <div class="h2 clearfix colelem shared_content" id="u5095-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u5095-4_content">
                <h2 id="u5095-2">Menu</h2>
            </div>
            <div class="clip_frame colelem shared_content" id="u8427" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8427_content">
                <!-- image -->
                <img class="block" id="u8427_img" alt="" width="60" height="32" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_60.png?crc=4029129870" data-savepage-src="images/sakura_60.png?crc=4029129870" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAgCAYAAABO6BuSAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVZSURBVHgB7VjNbxtVEJ9577kF8tG1miKiOM2KJJde6sAJIbXuuYc4NzjF3EAg1T5w4NTkxAnFlbhxsHNCcEki/oA4nEDiwzkUCTXFm8QmiKb1lqpqVe++Yca1myh1Pkwi00r+Sc/7NW/fm5nffKwBuuiiiy666KKL46LkuI4MaBMILxm23nBdY0xKA1zkSycEmD1XXiscdb6BlwzmlEkqomkidOs3CJb4t3DU+R3x8J3YWAKJ3IHK7TwcE1WXafzYxK3GaUCK83CUsYloqbR+lPkKOgCFlEPEnCjOY2Z7aDR12Jy7Q2PpVvfDWiQZGEh8D+HqPSAPCB14REd2XNsernKiiPqeL+eSNHp7TfywGNqOjS3zQg4QOYDo1m8SZM9W1jKt5P8eGo8rtClEmFSE+Wh5bTYWiyWIWcKPHaWU/wuddgMT5Ac9z4M2cOQYlmQhx4ATxnbPqEeIHtNjua7Q4OjUwNbtxf3mEicWrfBiYGGVqc2K4DT7xG0le4c9+ynUCq8ijLzDBLwKOHM5Npy4DbQaiUTyrF9R5M7Bf0NbSetURC/z7l320g41CIqtZB2Gz/ia6YtA8W1LIyF76KxWRbAwMlBem2o172395Eza6twa0dJVUElmhbdS2bwCJ4S2KL0dG82yqtea1z+g9b/CIPuTtfKeSXxKVzFAHITCAH4/oP8PkPMBaLjAy82D9W8i5a21K+VyudB8lxior68ve4lf9WWoZkLUcVR4nZmwzsZJNuWEaRF+dhCj7g6P50ILNzRQIgQsvF65VWxLYYkfPiTOo5r+jk65D9itvGm/ZK3/Fmp3DoLFHxWtcIx5PHxWXJSd4+HyeYaVKzaM4Wuti0EQLNQXfypX4CGlZVqOm5ubeXlWZcXCiI5rq7wob1gUPW1MTt7BIZKkkFqGkcyzxpRErqFgEU0wFfW85vXzaFhbrCrFPdW47afBOCnSoIJgIjQ6rRGJ43Kd9lhR4HL5qNVqKU4w11mx9MbGxvzedVjGDcNwrnGZaGzS41Fkwy2J8SqVSv29Uo5sUFdkp7tCzIsnd6/dSu5see2ZnrhbyZ6eHpc3KJStU4gXnOeuZsZrWGd7aDzFJWbShjT/4FFY6OvRSY5H/yB6DQ8Py7sWWOkZVnp2PzkxEHs+3lRe2NJghYSKrO+/Scr5HHTiTzbI71x/PyQtz+F9DKZ+oyDOct4lwMuf2cj9QVBnuEan5PnNMJi6tOXV94iiaH9//zVeoFn3CjzmmXqFpqL7QcqHxAmXl+xBchwSWd7MJJ9mfraveHIvwoYLQ1o9yFi7jOHyXjwpg2zkLDOrRGIU5DJluc4/DCeapVKcwsQbYa/ONnMOyy4184Dp7e1NS33jOMtw2l88TMndaFCpeJgcJ6c0K+1/BJEFjbw8khcQzhtmCRwBXqPW9r9m0goUhwAlLHccaPGGCoPFprKCgcqtfJUdIec6CLNWGy6hO/Tu6MfDvdjYwk2wiQugHEuQkTbvCW948K/2mofjoCOtZRMS+8OsrJxndI17YZhrZN7nUD0/fu1ubOw6nDA65mHJntIHc8gVt9Aux54u7UiJe5ceTzSzsUBitb9P/1rvkxHy6kEwu5u2x0HHv4cl0RmgXIiQ+UbZeMmGk9+idfmR1PCV98j4Hz+E/DOFiRaZh4l2vogOQkcpLYhEah4nnFVuN5OfbPyR/aK8foUrwgQ3HNI+FgIFXrFPzflUL0XysZGSTAxVug8ngP/lH49q40Mk2iJZCZ3P9Joc8YcGu0N6Amd3HT0uXsi/eMQgj/kY4YTGG4xLZxc9oUz+wv6nVa13XiZumNrRPW1rF1108Qz/Ah+ueLca9GaSAAAAAElFTkSuQmCC">
            </div>
            <style>
                #list-menu{
                    display: grid;
                    grid-template-columns: repeat(12, minmax(0, 1fr));
                    gap: 0.5rem;
                    justify-items: center;
                }
            </style>
            <div class="" id="list-menu" >

                <a class="nonblock nontext Button rounded-corners sh museBGSize clearfix grpelem shared_content" id="buttonu5326" data-savepage-href="menu.html" href="https://povarkova.com/sakura/menu.html" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="buttonu5326_content">
                    <!-- container box -->
                    <div class="bl rgba-background rounded-corners transition h4 clearfix grpelem" id="u5327-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <h4 id="u5327-2">Sushi &amp; Sashimi</h4>
                    </div>
                </a>
                <a class="nonblock nontext Button sh museBGSize clearfix grpelem shared_content" id="buttonu5772" data-savepage-href="menu.html" href="https://povarkova.com/sakura/menu.html" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="buttonu5772_content">
                    <!-- container box -->
                    <div class="bl rgba-background rounded-corners transition h4 clearfix grpelem" id="u5773-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <h4 id="u5773-2">Rolls</h4>
                    </div>
                </a>
                <a class="nonblock nontext Button sh museBGSize clearfix grpelem shared_content" id="buttonu5803" data-savepage-href="menu.html" href="https://povarkova.com/sakura/menu.html" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="buttonu5803_content">
                    <!-- container box -->
                    <div class="bl rgba-background rounded-corners transition h4 clearfix grpelem" id="u5804-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                        <h4 id="u5804-2">Lunch</h4>
                    </div>
                </a>
            </div>
            
        </section>


        <section class="intro_editor">
            <div class="rounded-corners clearfix colelem shared_content" id="u5965" data-content-guid="u5965_content">

                <div class="h2 clearfix colelem shared_content" id="u5981-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u5981-4_content">

                    <h2 id="u5981-2">Special Menu</h2>
                </div>
                <div class="clip_frame colelem shared_content" id="u8395" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8395_content">
                    <!-- image -->
                    <img class="block" id="u8395_img" alt="" width="60" height="32" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_60.png?crc=4029129870" data-savepage-src="images/sakura_60.png?crc=4029129870" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAgCAYAAABO6BuSAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVZSURBVHgB7VjNbxtVEJ9577kF8tG1miKiOM2KJJde6sAJIbXuuYc4NzjF3EAg1T5w4NTkxAnFlbhxsHNCcEki/oA4nEDiwzkUCTXFm8QmiKb1lqpqVe++Yca1myh1Pkwi00r+Sc/7NW/fm5nffKwBuuiiiy666KKL46LkuI4MaBMILxm23nBdY0xKA1zkSycEmD1XXiscdb6BlwzmlEkqomkidOs3CJb4t3DU+R3x8J3YWAKJ3IHK7TwcE1WXafzYxK3GaUCK83CUsYloqbR+lPkKOgCFlEPEnCjOY2Z7aDR12Jy7Q2PpVvfDWiQZGEh8D+HqPSAPCB14REd2XNsernKiiPqeL+eSNHp7TfywGNqOjS3zQg4QOYDo1m8SZM9W1jKt5P8eGo8rtClEmFSE+Wh5bTYWiyWIWcKPHaWU/wuddgMT5Ac9z4M2cOQYlmQhx4ATxnbPqEeIHtNjua7Q4OjUwNbtxf3mEicWrfBiYGGVqc2K4DT7xG0le4c9+ynUCq8ijLzDBLwKOHM5Npy4DbQaiUTyrF9R5M7Bf0NbSetURC/z7l320g41CIqtZB2Gz/ia6YtA8W1LIyF76KxWRbAwMlBem2o172395Eza6twa0dJVUElmhbdS2bwCJ4S2KL0dG82yqtea1z+g9b/CIPuTtfKeSXxKVzFAHITCAH4/oP8PkPMBaLjAy82D9W8i5a21K+VyudB8lxior68ve4lf9WWoZkLUcVR4nZmwzsZJNuWEaRF+dhCj7g6P50ILNzRQIgQsvF65VWxLYYkfPiTOo5r+jk65D9itvGm/ZK3/Fmp3DoLFHxWtcIx5PHxWXJSd4+HyeYaVKzaM4Wuti0EQLNQXfypX4CGlZVqOm5ubeXlWZcXCiI5rq7wob1gUPW1MTt7BIZKkkFqGkcyzxpRErqFgEU0wFfW85vXzaFhbrCrFPdW47afBOCnSoIJgIjQ6rRGJ43Kd9lhR4HL5qNVqKU4w11mx9MbGxvzedVjGDcNwrnGZaGzS41Fkwy2J8SqVSv29Uo5sUFdkp7tCzIsnd6/dSu5see2ZnrhbyZ6eHpc3KJStU4gXnOeuZsZrWGd7aDzFJWbShjT/4FFY6OvRSY5H/yB6DQ8Py7sWWOkZVnp2PzkxEHs+3lRe2NJghYSKrO+/Scr5HHTiTzbI71x/PyQtz+F9DKZ+oyDOct4lwMuf2cj9QVBnuEan5PnNMJi6tOXV94iiaH9//zVeoFn3CjzmmXqFpqL7QcqHxAmXl+xBchwSWd7MJJ9mfraveHIvwoYLQ1o9yFi7jOHyXjwpg2zkLDOrRGIU5DJluc4/DCeapVKcwsQbYa/ONnMOyy4184Dp7e1NS33jOMtw2l88TMndaFCpeJgcJ6c0K+1/BJEFjbw8khcQzhtmCRwBXqPW9r9m0goUhwAlLHccaPGGCoPFprKCgcqtfJUdIec6CLNWGy6hO/Tu6MfDvdjYwk2wiQugHEuQkTbvCW948K/2mofjoCOtZRMS+8OsrJxndI17YZhrZN7nUD0/fu1ubOw6nDA65mHJntIHc8gVt9Aux54u7UiJe5ceTzSzsUBitb9P/1rvkxHy6kEwu5u2x0HHv4cl0RmgXIiQ+UbZeMmGk9+idfmR1PCV98j4Hz+E/DOFiRaZh4l2vogOQkcpLYhEah4nnFVuN5OfbPyR/aK8foUrwgQ3HNI+FgIFXrFPzflUL0XysZGSTAxVug8ngP/lH49q40Mk2iJZCZ3P9Joc8YcGu0N6Amd3HT0uXsi/eMQgj/kY4YTGG4xLZxc9oUz+wv6nVa13XiZumNrRPW1rF1108Qz/Ah+ueLca9GaSAAAAAElFTkSuQmCC">
                </div>
                <div class="clearfix colelem" id="pu6120">

                    <div class="clearfix grpelem shared_content" id="u6120" data-content-guid="u6120_content">

                        <div class="clearfix colelem" id="pu6028-4">

                            <div class="h4 clearfix grpelem" id="u6028-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Ebi curry udon</h4>
                            </div>
                            <div class="grpelem" id="u6044" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6076-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$9.54</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6036-4">

                            <div class="text-2 clearfix grpelem" id="u6036-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Tempura shrimp, udon noodles, curry, green onions.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6094-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>320/180 g</p>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix grpelem shared_content" id="u6634" data-content-guid="u6634_content">

                        <div class="clearfix colelem" id="pu6639-4">

                            <div class="h4 clearfix grpelem" id="u6639-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Set of pork yakininku</h4>
                            </div>
                            <div class="grpelem" id="u6637" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6636-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$8.65</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6635-4">

                            <div class="text-2 clearfix grpelem" id="u6635-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Pork in ginger sauce, mayonnaise sauce, zukemno, salad.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6638-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>160/180 g</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix colelem" id="pu6211">

                    <div class="clearfix grpelem shared_content" id="u6211" data-content-guid="u6211_content">

                        <div class="clearfix colelem" id="pu6216-4">

                            <div class="h4 clearfix grpelem" id="u6216-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4 id="u6216-2">Pork ribs</h4>
                            </div>
                            <div class="grpelem" id="u6214" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6213-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$6.76</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6212-4">

                            <div class="text-2 clearfix grpelem" id="u6212-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Pork ribs, potatoes, rice with vegetables, miso soup.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6215-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>220/180 g</p>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix grpelem shared_content" id="u6717" data-content-guid="u6717_content">

                        <div class="clearfix colelem" id="pu6721-4">

                            <div class="h4 clearfix grpelem" id="u6721-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Pasta with shrimps</h4>
                            </div>
                            <div class="grpelem" id="u6719" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6718-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$7.54</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6722-4">

                            <div class="text-2 clearfix grpelem" id="u6722-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Spaghetti, cream sauce, tomato sauce, shrimps, garlic.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6720-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>310/180 g</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix colelem" id="pu6294">

                    <div class="clearfix grpelem shared_content" id="u6294" data-content-guid="u6294_content">

                        <div class="clearfix colelem" id="pu6296-4">

                            <div class="h4 clearfix grpelem shared_content" id="u6296-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u6296-4_content">

                                <h4>Teppan kimchi chicken</h4>
                            </div>
                            <div class="grpelem shared_content" id="u6295" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u6295_content">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem shared_content" id="u6298-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u6298-4_content">

                                <h4>$10.24</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6299-4">

                            <div class="text-2 clearfix grpelem shared_content" id="u6299-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-leftadjustmentdoneby="pu6299-4" data-content-guid="u6299-4_content">

                                <p>Chicken, kimchi cabbage, soy sprouts, green onions, egg.</p>
                            </div>
                            <div class="text-2 clearfix grpelem shared_content" id="u6297-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-leftadjustmentdoneby="pu6299-4" data-content-guid="u6297-4_content">

                                <p>320/180 g</p>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix grpelem shared_content" id="u6800" data-content-guid="u6800_content">

                        <div class="clearfix colelem" id="pu6801-4">

                            <div class="h4 clearfix grpelem" id="u6801-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Sushi set</h4>
                            </div>
                            <div class="grpelem" id="u6804" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6803-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$9.74</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6802-4">

                            <div class="text-2 clearfix grpelem" id="u6802-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Sushi, Tempura dragon roll, Spayshi shima-aji sankaku roll.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6805-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>120/100 g</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix colelem" id="pu6377">

                    <div class="clearfix grpelem shared_content" id="u6377" data-content-guid="u6377_content">

                        <div class="clearfix colelem" id="pu6381-4">

                            <div class="h4 clearfix grpelem" id="u6381-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4 id="u6381-2">Udon set with duck</h4>
                            </div>
                            <div class="grpelem" id="u6380" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6379-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$8.29</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6382-4">

                            <div class="text-2 clearfix grpelem" id="u6382-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Udon noodles, duck, cabbage, green onions, Yuzu citrus.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6378-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>590/150 g</p>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix grpelem shared_content" id="u6883" data-content-guid="u6883_content">

                        <div class="clearfix colelem" id="pu6887-4">

                            <div class="h4 clearfix grpelem" id="u6887-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Doria with shrimps</h4>
                            </div>
                            <div class="grpelem" id="u6886" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6885-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$10.86</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6888-4">

                            <div class="text-2 clearfix grpelem" id="u6888-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-leftadjustmentdoneby="pu6888-4">

                                <p>Shrimps, cheese, béchamel sauce, tomato sauce.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6884-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-leftadjustmentdoneby="pu6888-4">

                                <p>320/180 g</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix colelem" id="pu6460">

                    <div class="clearfix grpelem shared_content" id="u6460" data-content-guid="u6460_content">

                        <div class="clearfix colelem" id="pu6461-4">

                            <div class="h4 clearfix grpelem" id="u6461-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4 id="u6461-2">Gratin with sea bass</h4>
                            </div>
                            <div class="grpelem" id="u6465" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6463-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$6.85</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6464-4">

                            <div class="text-2 clearfix grpelem" id="u6464-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Sea bass, bacon, gratin sauce, mushrooms, onion.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6462-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>230/180 g</p>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix grpelem shared_content" id="u6966" data-content-guid="u6966_content">

                        <div class="clearfix colelem" id="pu6967-4">

                            <div class="h4 clearfix grpelem" id="u6967-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Tonkatsu set</h4>
                            </div>
                            <div class="grpelem" id="u6970" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6971-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$5.69</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6968-4">

                            <div class="text-2 clearfix grpelem" id="u6968-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Breaded pork, mix salad, mustard sauce, tonkatsu sauce.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6969-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>200/180 g</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clearfix colelem" id="pu6543">

                    <div class="clearfix grpelem shared_content" id="u6543" data-content-guid="u6543_content">

                        <div class="clearfix colelem" id="pu6545-4">

                            <div class="h4 clearfix grpelem" id="u6545-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Lunch mackerel miso</h4>
                            </div>
                            <div class="grpelem" id="u6544" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u6547-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$11.52</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu6548-4">

                            <div class="text-2 clearfix grpelem" id="u6548-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Mackerel, rice, zukemono, chuka salad, miso soup.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u6546-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>150/180 g</p>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix grpelem shared_content" id="u7049" data-content-guid="u7049_content">

                        <div class="clearfix colelem" id="pu7054-4">

                            <div class="h4 clearfix grpelem" id="u7054-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>Vegetable saute lunch</h4>
                            </div>
                            <div class="grpelem" id="u7051" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">
                                <!-- simple frame -->
                            </div>
                            <div class="h4 clearfix grpelem" id="u7052-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <h4>$8.29</h4>
                            </div>
                        </div>
                        <div class="clearfix colelem" id="pu7053-4">

                            <div class="text-2 clearfix grpelem" id="u7053-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>Fried vegetables, rice with vegetables, miso soup.</p>
                            </div>
                            <div class="text-2 clearfix grpelem" id="u7050-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter">

                                <p>200/180 g</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="banner-category">
            <div class="h2 clearfix colelem shared_content" id="u7148-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u7148-4_content">

                <h2 id="u7148-2">Gallery</h2>
            </div>
            <div class="clip_frame colelem shared_content" id="u8378" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8378_content">
                <!-- image -->
                <img class="block" id="u8378_img" alt="" width="60" height="32" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_60.png?crc=4029129870" data-savepage-src="images/sakura_60.png?crc=4029129870" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAgCAYAAABO6BuSAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVZSURBVHgB7VjNbxtVEJ9577kF8tG1miKiOM2KJJde6sAJIbXuuYc4NzjF3EAg1T5w4NTkxAnFlbhxsHNCcEki/oA4nEDiwzkUCTXFm8QmiKb1lqpqVe++Yca1myh1Pkwi00r+Sc/7NW/fm5nffKwBuuiiiy666KKL46LkuI4MaBMILxm23nBdY0xKA1zkSycEmD1XXiscdb6BlwzmlEkqomkidOs3CJb4t3DU+R3x8J3YWAKJ3IHK7TwcE1WXafzYxK3GaUCK83CUsYloqbR+lPkKOgCFlEPEnCjOY2Z7aDR12Jy7Q2PpVvfDWiQZGEh8D+HqPSAPCB14REd2XNsernKiiPqeL+eSNHp7TfywGNqOjS3zQg4QOYDo1m8SZM9W1jKt5P8eGo8rtClEmFSE+Wh5bTYWiyWIWcKPHaWU/wuddgMT5Ac9z4M2cOQYlmQhx4ATxnbPqEeIHtNjua7Q4OjUwNbtxf3mEicWrfBiYGGVqc2K4DT7xG0le4c9+ynUCq8ijLzDBLwKOHM5Npy4DbQaiUTyrF9R5M7Bf0NbSetURC/z7l320g41CIqtZB2Gz/ia6YtA8W1LIyF76KxWRbAwMlBem2o172395Eza6twa0dJVUElmhbdS2bwCJ4S2KL0dG82yqtea1z+g9b/CIPuTtfKeSXxKVzFAHITCAH4/oP8PkPMBaLjAy82D9W8i5a21K+VyudB8lxior68ve4lf9WWoZkLUcVR4nZmwzsZJNuWEaRF+dhCj7g6P50ILNzRQIgQsvF65VWxLYYkfPiTOo5r+jk65D9itvGm/ZK3/Fmp3DoLFHxWtcIx5PHxWXJSd4+HyeYaVKzaM4Wuti0EQLNQXfypX4CGlZVqOm5ubeXlWZcXCiI5rq7wob1gUPW1MTt7BIZKkkFqGkcyzxpRErqFgEU0wFfW85vXzaFhbrCrFPdW47afBOCnSoIJgIjQ6rRGJ43Kd9lhR4HL5qNVqKU4w11mx9MbGxvzedVjGDcNwrnGZaGzS41Fkwy2J8SqVSv29Uo5sUFdkp7tCzIsnd6/dSu5see2ZnrhbyZ6eHpc3KJStU4gXnOeuZsZrWGd7aDzFJWbShjT/4FFY6OvRSY5H/yB6DQ8Py7sWWOkZVnp2PzkxEHs+3lRe2NJghYSKrO+/Scr5HHTiTzbI71x/PyQtz+F9DKZ+oyDOct4lwMuf2cj9QVBnuEan5PnNMJi6tOXV94iiaH9//zVeoFn3CjzmmXqFpqL7QcqHxAmXl+xBchwSWd7MJJ9mfraveHIvwoYLQ1o9yFi7jOHyXjwpg2zkLDOrRGIU5DJluc4/DCeapVKcwsQbYa/ONnMOyy4184Dp7e1NS33jOMtw2l88TMndaFCpeJgcJ6c0K+1/BJEFjbw8khcQzhtmCRwBXqPW9r9m0goUhwAlLHccaPGGCoPFprKCgcqtfJUdIec6CLNWGy6hO/Tu6MfDvdjYwk2wiQugHEuQkTbvCW948K/2mofjoCOtZRMS+8OsrJxndI17YZhrZN7nUD0/fu1ubOw6nDA65mHJntIHc8gVt9Aux54u7UiJe5ceTzSzsUBitb9P/1rvkxHy6kEwu5u2x0HHv4cl0RmgXIiQ+UbZeMmGk9+idfmR1PCV98j4Hz+E/DOFiRaZh4l2vogOQkcpLYhEah4nnFVuN5OfbPyR/aK8foUrwgQ3HNI+FgIFXrFPzflUL0XysZGSTAxVug8ngP/lH49q40Mk2iJZCZ3P9Joc8YcGu0N6Amd3HT0uXsi/eMQgj/kY4YTGG4xLZxc9oUz+wv6nVa13XiZumNrRPW1rF1108Qz/Ah+ueLca9GaSAAAAAElFTkSuQmCC">
            </div>
            <div class="PamphletWidget clearfix colelem" id="pamphletu7179" data-islightbox="true" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-contentlayout="lightbox" data-transitionstyle="fading">
                <!-- none box -->
                <div class="ThumbGroup clearfix grpelem" id="u7190" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tablist">
                    <!-- none box -->
                    <div class="popup_anchor" id="u7193popup">
                        <div class="Thumb popup_element sh museBGSize clearfix" id="u7193" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="0" aria-controls="u7183" style="">

                            <div class="transition rgba-background grpelem shared_content" id="u7307" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u7307_content">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="popup_anchor" id="u7493popup">
                        <div class="Thumb popup_element sh museBGSize clearfix" id="u7493" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-controls="u7518" style="">

                            <div class="transition rgba-background grpelem shared_content" id="u7531" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u7531_content">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="popup_anchor" id="u7570popup">
                        <div class="Thumb popup_element sh museBGSize clearfix" id="u7570" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-controls="u7595" style="">

                            <div class="transition rgba-background grpelem shared_content" id="u7608" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u7608_content">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="popup_anchor" id="u7629popup">
                        <div class="Thumb popup_element sh museBGSize clearfix" id="u7629" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-controls="u7654" style="">

                            <div class="transition rgba-background grpelem shared_content" id="u7680" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u7680_content">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="popup_anchor" id="u7693popup">
                        <div class="Thumb popup_element sh museBGSize clearfix" id="u7693" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-controls="u7718" style="">

                            <div class="transition rgba-background grpelem shared_content" id="u7739" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u7739_content">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                    <div class="popup_anchor" id="u7757popup">
                        <div class="Thumb popup_element sh museBGSize clearfix" id="u7757" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-controls="u7782" style="">

                            <div class="transition rgba-background grpelem shared_content" id="u7808" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" data-content-guid="u7808_content">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popup_anchor" id="u7180popup" data-lightbox="true">

                </div>
                <div class="popup_anchor" id="u7184popup">

                </div>
                <div class="popup_anchor" id="u7186popup">

                </div>
            </div>
        </section>

        <section class="banner-slideshow">
            <div class="clearfix colelem" id="pu8354">
                <div class="browser_width grpelem shared_content" id="u8354-bw" data-content-guid="u8354-bw_content" style="height: 700px;">
                    <div class="museBGSize" id="u8354">
                        <!-- simple frame -->
                    </div>
                </div>
                <div class="browser_width grpelem" id="u8370-bw" style="height: 700px;">
                    <div class="rgba-background" id="u8370">

                        <div class="clearfix" id="u8370_align_to_page">
                            <div class="PamphletWidget clearfix allow_click_through grpelem" id="pamphletu8474" style="" data-islightbox="true" data-sizepolicy="fluidWidth" data-pintopage="page_fixedCenter" data-contentlayout="lightbox" data-transitionstyle="fading">
                                <!-- none box -->


                                <div class="ThumbGroup clearfix grpelem" data-col-pos="0" id="u8475" data-sizepolicy="fluidWidth" data-pintopage="page_fixedCenter" style="pointer-events: none; width: 100%; margin-left: 0%; left: 0px; height: 122px;">
                                    <!-- none box -->
                                    <div class="popup_anchor allow_click_through grpelem" data-col-pos="0" id="u8477popup" style="height: 122px; pointer-events: none;">
                                        <div class="Thumb popup_element transition museBGSize wp-tab-active" data-col-pos="0" id="u8477" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-leftadjustmentdoneby="u8477popup" role="button" tabindex="0" aria-haspopup="true" aria-controls="u8481" style="height: 122px;">
                                            <!-- simple frame -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="seeding">
            <div class="clearfix colelem" id="pu8760">

                <div class="clip_frame grpelem" id="u8760">
                    <!-- image -->
                    <img class="block" id="u8760_img" alt="" data-heightwidthratio="0.41568627450980394" data-image-width="255" data-image-height="106" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_255_l.png?crc=4284932970" data-savepage-src="images/sakura_255_l.png?crc=4284932970" src="data:image/png;base64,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">
                </div>
                <div class="PamphletWidget clearfix grpelem wp-slideshow-playing" id="pamphletu8640" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-contentlayout="stack" data-transitionstyle="fading">
                    <!-- none box -->
                    <div class="popup_anchor" id="u8645popup">
                        <div class="ContainerGroup clearfix" id="u8645" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" style="width: 0px; height: 0px;">
                            <!-- stack box -->
                            <div class="Container clearfix grpelem wp-panel" id="u8647" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tabpanel" aria-labelledby="u8643" style="display: none;">

                                <div class="clearfix grpelem shared_content" id="u8632" data-content-guid="u8632_content">

                                    <div class="h4 clearfix colelem" id="u8608-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <h4>Safwan Morris</h4>
                                    </div>
                                    <div class="text-4 clearfix colelem" id="u8616-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <p>Restaurant visitor</p>
                                    </div>
                                    <div class="text-1 clearfix colelem" id="u8624-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <p id="u8624-2">Everything is delicious and fresh, the fish from Japan. Great selection of soups
                                            and noodles, lots of authentic Japanese snacks. We also go here for business lunches, there is
                                            plenty to choose, bento lunches and the price is very pleasant. There are always a lot of
                                            Japanese people in the restaurant for us this is an indicator of quality!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="Container clearfix grpelem wp-panel wp-panel-active" id="u10990" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tabpanel" aria-labelledby="u10972" style="display: block;">

                                <div class="clearfix grpelem shared_content" id="u11057" data-content-guid="u11057_content">

                                    <div class="h4 clearfix colelem relative" id="u11059-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">
                                        <div class="thumb-review">
                                            <img src="https://i.pinimg.com/474x/d1/0c/20/d10c20f9aeaeccf5cbaca48ab52d3b67.jpg" alt="">
                                        </div>

                                        <h4>Katy Galloway</h4>
                                    </div>
                                    <div class="text-4 clearfix colelem" id="u11058-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <p>Restaurant visitor</p>
                                    </div>
                                    <div class="text-1 clearfix colelem" id="u11060-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <p id="u11060-2">We ordered udon noodles, plum wine, a set of rolls with sashimi, a dish that is
                                            cooked in broth right in front of us, desserts. We ate too much and were happy with the
                                            freshness of the food, everything just melted in our mouth! Thanks to the chef, who has kept his
                                            restaurant up to date for so many years. We will definitely come back here!</p>
                                    </div>
                                </div>
                            </div>
                            <div class="Container clearfix grpelem wp-panel" id="u11044" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tabpanel" aria-labelledby="u11031" style="display: none;">

                                <div class="clearfix grpelem shared_content" id="u11109" data-content-guid="u11109_content">

                                    <div class="h4 clearfix colelem" id="u11111-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <h4>Eduardo Santos</h4>
                                    </div>
                                    <div class="text-4 clearfix colelem" id="u11110-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <p>Restaurant visitor</p>
                                    </div>
                                    <div class="text-1 clearfix colelem" id="u11112-4" data-sizepolicy="fixed" data-pintopage="page_fixedLeft">

                                        <p id="u11112-2">We were literally an hour ago. Wonderful atmosphere. Courteous and friendly
                                            staff. The case when care is felt right at the entrance. I'm not a big fan of sushi, even in
                                            Japan I ate them a couple of times. But the rest of the menu is beyond praise. And, not the most
                                            important, but the most revealing one is the ability to cook rice.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ThumbGroup clearfix grpelem" id="u8641" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tablist">
                        <!-- none box -->
                        <div class="popup_anchor" id="u8643popup">
                            <div class="Thumb popup_element transition rounded-corners" id="u8643" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-selected="false" aria-controls="u8647" style="">
                                <!-- simple frame -->
                            </div>
                        </div>
                        <div class="popup_anchor" id="u10972popup">
                            <div class="Thumb popup_element transition rounded-corners wp-tab-active PamphletThumbSelected" id="u10972" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="0" aria-selected="true" aria-controls="u10990" style="">
                                <!-- simple frame -->
                            </div>
                        </div>
                        <div class="popup_anchor" id="u11031popup">
                            <div class="Thumb popup_element transition rounded-corners" id="u11031" data-sizepolicy="fixed" data-pintopage="page_fixedLeft" role="tab" tabindex="-1" aria-selected="false" aria-controls="u11044" style="">
                                <!-- simple frame -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="clip_frame grpelem" id="u8780">
                    <!-- image -->
                    <img class="block" id="u8780_img" alt="" data-heightwidthratio="0.42" data-image-width="200" data-image-height="84" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_200_r.png?crc=525472579" data-savepage-src="images/sakura_200_r.png?crc=525472579" src="data:image/png;base64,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">
                </div>
            </div>
        </section>

        <section class="post-related">
            <div class="h2 clearfix colelem shared_content" id="u8800-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8800-4_content">

                <h2 id="u8800-2">Events</h2>
            </div>
            <div class="clip_frame colelem shared_content" id="u8801" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8801_content">
                <!-- image -->
                <img class="block" id="u8801_img" alt="" width="60" height="32" data-savepage-currentsrc="https://povarkova.com/sakura/images/sakura_60.png?crc=4029129870" data-savepage-src="images/sakura_60.png?crc=4029129870" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAgCAYAAABO6BuSAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAVZSURBVHgB7VjNbxtVEJ9577kF8tG1miKiOM2KJJde6sAJIbXuuYc4NzjF3EAg1T5w4NTkxAnFlbhxsHNCcEki/oA4nEDiwzkUCTXFm8QmiKb1lqpqVe++Yca1myh1Pkwi00r+Sc/7NW/fm5nffKwBuuiiiy666KKL46LkuI4MaBMILxm23nBdY0xKA1zkSycEmD1XXiscdb6BlwzmlEkqomkidOs3CJb4t3DU+R3x8J3YWAKJ3IHK7TwcE1WXafzYxK3GaUCK83CUsYloqbR+lPkKOgCFlEPEnCjOY2Z7aDR12Jy7Q2PpVvfDWiQZGEh8D+HqPSAPCB14REd2XNsernKiiPqeL+eSNHp7TfywGNqOjS3zQg4QOYDo1m8SZM9W1jKt5P8eGo8rtClEmFSE+Wh5bTYWiyWIWcKPHaWU/wuddgMT5Ac9z4M2cOQYlmQhx4ATxnbPqEeIHtNjua7Q4OjUwNbtxf3mEicWrfBiYGGVqc2K4DT7xG0le4c9+ynUCq8ijLzDBLwKOHM5Npy4DbQaiUTyrF9R5M7Bf0NbSetURC/z7l320g41CIqtZB2Gz/ia6YtA8W1LIyF76KxWRbAwMlBem2o172395Eza6twa0dJVUElmhbdS2bwCJ4S2KL0dG82yqtea1z+g9b/CIPuTtfKeSXxKVzFAHITCAH4/oP8PkPMBaLjAy82D9W8i5a21K+VyudB8lxior68ve4lf9WWoZkLUcVR4nZmwzsZJNuWEaRF+dhCj7g6P50ILNzRQIgQsvF65VWxLYYkfPiTOo5r+jk65D9itvGm/ZK3/Fmp3DoLFHxWtcIx5PHxWXJSd4+HyeYaVKzaM4Wuti0EQLNQXfypX4CGlZVqOm5ubeXlWZcXCiI5rq7wob1gUPW1MTt7BIZKkkFqGkcyzxpRErqFgEU0wFfW85vXzaFhbrCrFPdW47afBOCnSoIJgIjQ6rRGJ43Kd9lhR4HL5qNVqKU4w11mx9MbGxvzedVjGDcNwrnGZaGzS41Fkwy2J8SqVSv29Uo5sUFdkp7tCzIsnd6/dSu5see2ZnrhbyZ6eHpc3KJStU4gXnOeuZsZrWGd7aDzFJWbShjT/4FFY6OvRSY5H/yB6DQ8Py7sWWOkZVnp2PzkxEHs+3lRe2NJghYSKrO+/Scr5HHTiTzbI71x/PyQtz+F9DKZ+oyDOct4lwMuf2cj9QVBnuEan5PnNMJi6tOXV94iiaH9//zVeoFn3CjzmmXqFpqL7QcqHxAmXl+xBchwSWd7MJJ9mfraveHIvwoYLQ1o9yFi7jOHyXjwpg2zkLDOrRGIU5DJluc4/DCeapVKcwsQbYa/ONnMOyy4184Dp7e1NS33jOMtw2l88TMndaFCpeJgcJ6c0K+1/BJEFjbw8khcQzhtmCRwBXqPW9r9m0goUhwAlLHccaPGGCoPFprKCgcqtfJUdIec6CLNWGy6hO/Tu6MfDvdjYwk2wiQugHEuQkTbvCW948K/2mofjoCOtZRMS+8OsrJxndI17YZhrZN7nUD0/fu1ubOw6nDA65mHJntIHc8gVt9Aux54u7UiJe5ceTzSzsUBitb9P/1rvkxHy6kEwu5u2x0HHv4cl0RmgXIiQ+UbZeMmGk9+idfmR1PCV98j4Hz+E/DOFiRaZh4l2vogOQkcpLYhEah4nnFVuN5OfbPyR/aK8foUrwgQ3HNI+FgIFXrFPzflUL0XysZGSTAxVug8ngP/lH49q40Mk2iJZCZ3P9Joc8YcGu0N6Amd3HT0uXsi/eMQgj/kY4YTGG4xLZxc9oUz+wv6nVa13XiZumNrRPW1rF1108Qz/Ah+ueLca9GaSAAAAAElFTkSuQmCC">
            </div>
            <div class="clearfix colelem shared_content" id="pu8924" data-content-guid="pu8924_content">

                <div class="museBGSize rounded-corners grpelem shared_content" id="u8924" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8924_content">
                    <!-- simple frame -->
                </div>
                <div class="museBGSize rounded-corners grpelem shared_content" id="u10260" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10260_content">
                    <!-- simple frame -->
                </div>
                <div class="museBGSize rounded-corners grpelem shared_content" id="u10363" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10363_content">
                    <!-- simple frame -->
                </div>
            </div>
            <div class="clearfix colelem" id="pu8940">

                <div class="rounded-corners clearfix grpelem" id="u8940">

                    <div class="text-4 clearfix colelem shared_content" id="u8948-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8948-4_content">

                        <p>Mar 27, 2021</p>
                    </div>
                    <div class="h4 clearfix colelem shared_content" id="u8956-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8956-4_content">

                        <h4>Veranda Season Open</h4>
                    </div>
                    <div class="text-2 clearfix colelem shared_content" id="u8964-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8964-4_content">

                        <p>We have opened our veranda and are ready to drink refreshing cocktails prepared for yours by our chef
                            bartender.</p>
                    </div>
                    <a class="nonblock nontext transition Link-Style-2 clearfix colelem shared_content" id="u8972-4" data-savepage-href="event-single.html" href="https://povarkova.com/sakura/event-single.html" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u8972-4_content">

                        <p id="u8972-2"><span id="u8972">Read more</span></p>
                    </a>
                </div>
                <div class="rounded-corners clearfix grpelem" id="u10258">

                    <div class="text-4 clearfix colelem shared_content" id="u10257-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10257-4_content">

                        <p>Feb 02, 2021</p>
                    </div>
                    <div class="h4 clearfix colelem shared_content" id="u10256-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10256-4_content">

                        <h4>New Special Menu</h4>
                    </div>
                    <div class="text-2 clearfix colelem shared_content" id="u10255-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10255-4_content">

                        <p>Tartare with rice pudding and fried onions are already on the menu. And be sure to try the new roll
                            with salmon...</p>
                    </div>
                    <a class="nonblock nontext transition Link-Style-2 clearfix colelem shared_content" id="u10259-4" data-savepage-href="event-single.html" href="https://povarkova.com/sakura/event-single.html" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10259-4_content">

                        <p id="u10259-2"><span id="u10259">Read more</span></p>
                    </a>
                </div>
                <div class="rounded-corners clearfix grpelem" id="u10368">

                    <div class="text-4 clearfix colelem shared_content" id="u10367-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10367-4_content">

                        <p>Jan 17, 2021</p>
                    </div>
                    <div class="h4 clearfix colelem shared_content" id="u10366-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10366-4_content">

                        <h4>Meet the Sets in Sakura!</h4>
                    </div>
                    <div class="text-2 clearfix colelem shared_content" id="u10369-4" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10369-4_content">

                        <p>You have asked for a long time, and we have made - 5 perfectly harmonious sets, among which there is
                            one for everyone.</p>
                    </div>
                    <a class="nonblock nontext transition Link-Style-2 clearfix colelem shared_content" id="u10365-4" data-savepage-href="event-single.html" href="https://povarkova.com/sakura/event-single.html" data-sizepolicy="fixed" data-pintopage="page_fixedCenter" data-content-guid="u10365-4_content">

                        <p id="u10365-2"><span id="u10365">Read more</span></p>
                    </a>
                </div>
            </div>
        </section>

        <!-- </div> -->
    </div>
    <?php
    include 'component/contact.php';
    include 'component/footer.php';
    ?>
</body>

</html>