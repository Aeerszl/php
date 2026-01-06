<?php

setcookie("isim", "yakup");




setcookie("isim", "yakup", time() -(60 * 60));//sbitince ekrana bitti mesajı yazar 
                                              //setcookie("isim", "yakup", time() +(60 * 60));  verirsek 1 saat sonra cookie silinir



echo $_COOKIE["isim"];




















?>