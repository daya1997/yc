<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
    include_once('config.php');
    /* Get User Data From Database */
    $aid='1002'; /* User ID */
    $applicant_name=trim('Dipankar Biswas');
    $applicant_ph=trim('973312121');
    $applicant_details_blank="NR";
    $order_id='52456'; /* Order ID */
    $app_fees=1; /* INR */
    $txn_no="odr_dwdwdwhhx_001"; /* You can generate manualy but Unique  */

    if($app_fees>0)
    {
        /* Send Others Data by $txID='TXNNO-ORDERID-NAME-EMAIL-PHONE-ETC' */
        $txID=$txn_no."-".$order_id."-".$applicant_name."-".$applicant_ph;
        $str="$merchantID|DOM|IN|INR|$app_fees|Other|$returnURL|$returnURL|SBIEPAY|$txID|$aid|NB|ONLINE|ONLINE";
        require_once('AES128_php.php'); 
        $aes = new AESEncDec();
        echo "plain text - ".$str;
        
        echo "encrypted - ".$EncryptTrans = $aes->encrypt($str,"A7C9F96EEE0602A61F184F4F1B92F0566B9E61D98059729EAD3229F882E81C3A");
    ?>

    <html>
        <body>
            <h2 style="font-family:Arial; font-size:18px; font-weight:bold; color:#1799be;">Please click the button for transfer to SBI ePay Gateway.</h2>
            <form name="ecom" method="post" action="<?=$paymentURL;?>">
                <input type="hidden" name="EncryptTrans" value="<?php echo $EncryptTrans; ?>">
                <input type="hidden" name="merchIdVal" value ="<?=$merchantID;?>"/>
                <input type="Submit" value="Go To SBI ePay" />
            </form>
        </body>
    </html>
    <?
    exit();
    }
    else
    {
    $error_msg="There was an error with your application. Please try again.";
    }
?>