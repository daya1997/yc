<?php
/*ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
*/
    include_once('config.php');
    /* Get User Data From Database */
    $aid=$_REQUEST['id']; /* User ID */
    $course_code = $_REQUEST['course_code'];
    $email = $_REQUEST['email'];
    $applicant_name=trim($_REQUEST['name']);
    $applicant_ph=trim($_REQUEST['number']);
    $applicant_details_blank="NR";
    $order_id= rand("1054","5643").'52456'; /* Order ID */
    $app_fees=$_REQUEST['amount']; /* INR */
    $app_fees = str_replace(' ', '', $app_fees);
    $txn_no="odr_dwdwdwhhx_001_SR_NG"; /* You can generate manualy but Unique  */
    $ids = $_REQUEST['ids'];
    if(isset($_REQUEST['type'])) {
        $type = $_REQUEST['type'];
    } else if($_REQUEST['type']) {
        $type = $_REQUEST['type'];
    }
    else {
        $type = 'Registration';
    }
    
    $id_course = $aid.",".$course_code.",".$applicant_name.",".$email.",".$type.",".$ids;
    
    if($app_fees>0)
    {
        /* Send Others Data by $txID='TXNNO-ORDERID-NAME-EMAIL-PHONE-ETC' */
        $txID=$txn_no."-".$order_id."-".$applicant_name."-".$applicant_ph;
        $str="$merchantID|DOM|IN|INR|$app_fees|$id_course|$returnURL|$returnURL|SBIEPAY|$txID|$aid|NB|ONLINE|ONLINE";
        require_once('AES128_php.php'); 
        $aes = new AESEncDec();
        $EncryptTrans = $aes->encrypt($str,$merchantKey);
    ?>

    <html>
        <head>
            <meta name="viewport" content="width=device-width">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        </head>
        <body>
            <!--<h2 style="font-family:Arial; font-size:18px; font-weight:bold; color:#1799be;">आपण नोंदणी फी  भरल्याशिवाय आपली नोंदणी ग्राह्य धरली जाणार नाही कृपया याची नोंद घ्यावी. नोंदणी फी भरण्यासाठी खालील बटणावर क्लिक करा.</h2>-->
            <h2 style="font-family:Arial; font-size:18px; font-weight:bold; color:#1799be;">Please wait we are redirecting you to Payment Gateway...</h2>
            <p style="font-size:10px">Note: If you are not redirected to Payment Gateway, please click below Button to proceed.</p>
            <form name="ecom" id="form" method="post" action="<?=$paymentURL;?>">
                <input type="hidden" name="EncryptTrans" value="<?php echo $EncryptTrans; ?>">
                <input type="hidden" name="merchIdVal" value ="<?=$merchantID;?>"/>
                <input type="Submit" id="btnGo" value="Go To SBI ePay" />
            </form>
        </body>
        <script>
            $(document).ready(function() {
                var button = document.getElementById("btnGo");
                //document.getElementById("form").submit();
                button.click();
            });
        </script>
    </html>
    <?
    exit();
    }
    else
    {
    $error_msg="There was an error with your application. Please try again.";
    }
    
    
    
?>