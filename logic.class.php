<?php
class Logic_of_PHP
{
    static function largeNumber($number_One,$number_Two,$number_Three)
    {
        
        $largestNumber = null;

        if ($number_One > $number_Two && $number_One > $number_Three) {
            $largestNumber = $number_One;
        } elseif ($number_Two > $number_One && $number_Two > $number_Three) {
            $largestNumber = $number_Two;
        } else {
            $largestNumber = $number_Three;
        }
        return $largestNumber;
    }



    static function facterial($number){
         
        $result=1;
         
       for ($i=1; $i<=$number; $i++) { 
        $result*=$i;
       }
        return $result;
    }

    static function primeNumber($number){
        if ($number<2) {
            return false;
        }
        for ($i=2; $i <$number ; $i++) { 
            if ($number% $i==0) {
               return false;
            }
        }
        return true;


    }

    static function check_Result($number){

           $result=null; 
        if ($number>=80 && $number<=100) {
            $result=" Your number is $number & your result is <span style='color:green; font-size:50px'>A+</span>";
        }else if ($number>=70 && $number<=79) {
            $result=" Your number is $number & your result is <span style='color:green; font-size:50px'>A</span>";
        }else if ($number>=60 && $number<=69) {
            $result=" Your number is $number & your result is <span style='color:green; font-size:50px'>A-</span>";
        }else if ($number>=50 && $number<=59) {
            $result=" Your number is $number & your result is <span style='color:green; font-size:50px'>B</span>";
        }else if ($number>=1 && $number<50) {
            $result=" Your number is $number & you are <span style='color:Red; font-size:40px'>FAIL</span>";
        }else{
            $result="It's not a valid mark.";
        }

        return $result;
    }
}
