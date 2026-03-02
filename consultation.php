<?php
ini_set('display_errors', 0);

$error = '';
$recap_error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {

    if(empty($_POST['g-recaptcha-response'])) {

        $recap_error = "<div class='alert alert-danger text-center mt-3'>
        Recaptcha Required.
        </div>";

    } else {

        $secretkey = "6LfogyApAAAAAKJn3lrm-5ZU9ZjqTmXxjCTxzo3g";
        $ip = $_SERVER['REMOTE_ADDR'];
        $response = $_POST['g-recaptcha-response'];

        $url = "https://www.google.com/recaptcha/api/siteverify";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'secret' => $secretkey,
            'response' => $response,
            'remoteip' => $ip
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $fire = curl_exec($ch);

        if(!$fire) {

            curl_close($ch);
            $recap_error = "<div class='alert alert-danger text-center'>
            reCAPTCHA verification failed. Try again.
            </div>";

        } else {

            curl_close($ch);
            $data = json_decode($fire);

            if(isset($data->success) && $data->success === true) {

                // Sanitize Fields
                $first_name = htmlspecialchars(trim($_POST['f_name']));
                $email      = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
                $phone      = htmlspecialchars(trim($_POST["phone"]));
                $street     = htmlspecialchars(trim($_POST["street"]));
                $city       = htmlspecialchars(trim($_POST["city"]));
                $state      = htmlspecialchars(trim($_POST["state"]));
                $zip        = htmlspecialchars(trim($_POST["zip"]));
                $help       = htmlspecialchars(trim($_POST["help"]));
                $hear       = htmlspecialchars(trim($_POST["hear"]));
                $message    = htmlspecialchars(trim($_POST["message"]));

                // Validate Email
                if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                    $error = "<div class='alert alert-danger text-center'>
                    Invalid email address.
                    </div>";

                }
                elseif(empty($first_name) || empty($email) || empty($phone) || empty($message)) {

                    $error = "<div class='alert alert-danger text-center'>
                    All required fields must be filled.
                    </div>";

                } else {

                    /* ===============================
                       EMAIL TEMPLATE (YOUR DESIGN)
                       =============================== */

               $emailmsg ='<head>

  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    @media screen and (max-width: 720px) {
      body .c-v84rpm {
        width: 100% !important;
        max-width: 720px !important;
      }
      body .c-v84rpm .c-7bgiy1 .c-1c86scm {
        display: none !important;
      }
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-pekv9n .c-1qv5bbj,
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-1c9o9ex .c-1qv5bbj,
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-90qmnj .c-1qv5bbj {
        border-width: 1px 0 0 !important;
      }
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-183lp8j .c-1qv5bbj {
        border-width: 1px 0 !important;
      }
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-pekv9n .c-1qv5bbj {
        padding-left: 12px !important;
        padding-right: 12px !important;
      }
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-1c9o9ex .c-1qv5bbj,
      body .c-v84rpm .c-7bgiy1 .c-f1bud4 .c-90qmnj .c-1qv5bbj {
        padding-left: 8px !important;
        padding-right: 8px !important;
      }
      body .c-v84rpm .c-ry4gth .c-1dhsbqv {
        display: none !important;
      }
    }


    @media screen and (max-width: 720px) {
      body .c-v84rpm .c-ry4gth .c-1vld4cz {
        padding-bottom: 10px !important;
      }
    }
  </style>
  <title>Hello To Stellar Remodels LLC</title>
</head>

<body style="margin: 0; padding: 0; font-weight: 300; font-stretch: normal; font-size: 14px; letter-spacing: .35px;  background: #343a40; color: #333333;">
  <table border="1" cellpadding="0" cellspacing="0" align="center" class="c-v84rpm" style="border: 0 none; border-collapse: separate; width: 720px;" width="720">
    <tbody>
      <tr class="c-1syf3pb" style="border: 0 none; border-collapse: separate; height: 114px;">
        <td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">
          <table align="center" border="1" cellpadding="0" cellspacing="0" class="c-f1bud4" style="border: 0 none; border-collapse: separate;">
            <tbody>
              <tr align="center" class="c-1p7a68j" style="border: 0 none; border-collapse: separate; padding: 16px 0 15px;">
                <td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle"><img alt="" src="https://stellarremodelsllc.com/img/stellaremail.png" class="c-1shuxio" style="border: 0 none; line-height: 100%; outline: none; text-decoration: none; height: 100px; width: 300px;" width="120" height="33"></td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr class="c-7bgiy1" style="border: 0 none; border-collapse: separate; -webkit-box-shadow: 0 3px 5px rgba(0,0,0,0.04); -moz-box-shadow: 0 3px 5px rgba(0,0,0,0.04); box-shadow: 0 3px 5px rgba(0,0,0,0.04);">
        <td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">
          <table align="center" border="1" cellpadding="0" cellspacing="0" class="c-f1bud4" style="border: 0 none; border-collapse: separate; width: 100%;" width="100%">
            <tbody>
              <tr class="c-pekv9n" style="border: 0 none; border-collapse: separate; text-align: center;" align="center">
                <td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">
                  <table border="1" cellpadding="0" cellspacing="0" width="100%" class="c-1qv5bbj" style="border: 0 none; border-collapse: separate; border-color: #E3E3E3; border-style: solid; width: 100%; border-width: 1px 1px 0; background: #FBFCFC; padding: 40px 54px 42px;">
                    <tbody>
                      <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-1m9emfx c-zjwfhk" style="border: 0 none; border-collapse: separate; vertical-align: middle; font-family: &quot; HelveticaNeueLight&quot;,&quot;HelveticaNeue-Light&quot;,&quot;HelveticaNeueLight&quot;,&quot;HelveticaNeue&quot;,&quot;HelveticaNeue&quot;,Helvetica,Arial,&quot;LucidaGrande&quot;,sans-serif;font-weight: 300; color: #1D2531; font-size: 25.45455px;"
                          valign="middle">Text</td>
                      </tr>
                      <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">Name: '.$first_name.' </td>
                      </tr>
                          <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">Email: '.$email.' </td>
                      </tr>
                            <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">Phone: '.$phone.' </td>
                      </tr>
                         <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">Street: '.$street .' </td>
                      </tr>
                         <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">City: '.$city.' </td>
                      </tr>
                       <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">State: '.$state .' </td>
                      </tr>
                      
                        <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">Zip code: '.$zip .' </td>
                      </tr>
                       <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">How can we help you? '.$help .' </td>
                      </tr>
                       <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 600;  font-size: 25px; padding-top: 20px;"
                          valign="middle">How did you hear about us? '.$hear .' </td>
                      </tr>
                      
                      <tr style="border: 0 none; border-collapse: separate;">
                        <td class="c-46vhq4 c-4w6eli" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 400;  font-size: 18px; padding-top: 20px;""
                          valign="middle"><br>Comment: '.$message.'.<br></td>
                      </tr>
                 
                      <tr style="border: 0 none; border-collapse: separate;">
                      <td class="c-eitm3s c-16v5f34" style="border: 0 none; color:black; border-collapse: separate; vertical-align: middle; font-family: Roboto;font-weight: 400;  font-size: 14px; padding-top: 20px;"" valign="middle"">
                      Please contact us for further assistance at <a href="mailto:contact@stellarremodelsllc.com">contact@stellarremodelsllc.com.</a>
                      </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
                </tbody>
                </table>
        </td>
        </tr>
        </tbody>
        </table>
        </td>
        </tr>
        </tbody>
        </table>
        </td>
        </tr>
        </tbody>
        </table>
        </td>
      </tr>
      <tr class="c-ry4gth" style="border: 0 none; border-collapse: separate;">
        <td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">
          <table border="1" cellpadding="0" cellspacing="0" width="100%" class="c-1vld4cz" style="border: 0 none; border-collapse: separate; padding-top: 26px; padding-bottom: 26px;">
            <tbody>
              <tr style="border: 0 none; border-collapse: separate;">
                <td style="border: 0 none; border-collapse: separate; vertical-align: middle;" valign="middle">
                </td>
              </tr>
            </tbody>
          </table>
                  </a>
                </td>
              </tr>
            </tbody>
          </table>

        </td>
      </tr>
    </tbody>
  </table>
</body>';


                    $to = "contact@stellarremodelsllc.com";
                    $subject = "New Consultation Form Submission";

                    $headers = "MIME-Version: 1.0\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
                    $headers .= "From: Stellar Remodels LLC <contact@stellarremodelsllc.com>\r\n";

                    if(mail($to, $subject, $emailmsg, $headers)) {

                        $error = "<div class='alert alert-success text-center'>
                        Thanks for submitting your request. We will contact you soon.
                        </div>";

                        $_POST = []; // clear form after success

                    } else {

                        $error = "<div class='alert alert-danger text-center'>
                        Email sending failed.
                        </div>";
                    }
                }

            } else {

                $recap_error = "<div class='alert alert-danger text-center'>
                Invalid reCAPTCHA. Please try again.
                </div>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Stellar Remodel - Consultation</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">


        

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=Lato&family=Oswald:wght@200;300;400&display=swap" rel="stylesheet">
        
        <!-- CSS Libraries -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.css" rel="stylesheet">
 <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->
        <link href="css/style.css" rel="stylesheet">

   <!-- Google reCAPTCHA CDN -->
    <script src= 
        "https://www.google.com/recaptcha/api.js" async defer> 
    </script> 
    <link rel="stylesheet" href="nicepage.css" media="screen">
<link rel="stylesheet" href="Home.css" media="screen">
<!--     <script class="u-script" type="text/javascript" src="jquery.js" defer=""></script>
    <script class="u-script" type="text/javascript" src="nicepage.js" defer=""></script> -->
          <link id="u-theme-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i|Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i">
    <link id="u-page-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i|'Work Sans':100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i">
      <link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@100;300;400;500;600;700;800&display=swap" rel="stylesheet">
   <style>

.process { 
  
  background-color: #2086c8;
    /* background-image:url("home.png");  */
  
 background:linear-gradient(
      rgba(255, 255, 255, 0.44), 
      rgba(255, 255, 255, 0.44)
    ), url('img/consultation-banner.jpg');
   max-width: 100%;
  height:60vh;
  
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
}
 .process-header-para{
   /* top: -170; */
   /*padding-top: 10%;*/
 font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 18px;
   color: black;
}
.process-header-heading{
  font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 36px;
/*line-height: 54px;*/
text-align: center;
color: black;
  padding-top: 10%;
}
@media (max-width:1200px){
  .process-header-heading{
padding-top: 30%;
  }

  .req-heading{
    padding-top: 15% !important;
  }
    .request-consultation{
  height:60vh !important;
}
}
.work-header-heading{
  font-family: 'Work Sans';
font-style: normal;
font-weight: 500;
font-size: 36px;
color: #D77A67;
}
.work-header-para{
  font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 18px;
color: #000000;
}
.work-items-heading{
font-family: 'Work Sans';
font-style: normal;
font-weight: 500;
font-size: 28px;
color: #000000;
margin-top: 0 !important;
}
.work-items-para{
  font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 18px;
color: #000000;
margin-top: -15px !important;

  }
  .work-items{
    margin-top: 50px;
  }
  .request-consultation{
  
  background-color: #2086c8;
    /* background-image:url("home.png");  */
  
 background:linear-gradient(
      rgba(26, 18, 18, 0.5), 
      rgba(26, 18, 18, 0.5)
    ), url('img/request consultation.png');
   max-width: 100%;
  height:50vh;
 
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;

  }
  .req-heading{
   font-family: 'Work Sans';
font-style: normal;
font-weight: 500;
font-size: 36px;
color: #FFFFFF;
  padding-top: 5%;

  }
  .req-para{
font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 18px;
line-height: 27px;
color: #FFFFFF;
  }
  .req-btn{
 background: #D77A67;
border-radius: 5px;
font-family: 'Work Sans';
font-style: normal;
font-weight: 600;
font-size: 18px;
color: #FFFFFF;
  }
  .consultation-head{
    font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 36px;
color: #D77A67;

  }
  .request-form label{

font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 16px;
color: #626262;
  }
  .request-form input::placeholder{
    font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 16px;
color: #DDDDDD;
  }
    .request-form textarea::placeholder{
    font-family: 'Work Sans';
font-style: normal;
font-weight: normal;
font-size: 16px;
color: #DDDDDD;
  }
  .request-form .btn{
    background: #D77A67;
border-radius: 5px;
font-family: 'Work Sans';
font-style: normal;
font-weight: 500;
font-size: 14px;
color: #FFFFFF;
  }
    </style>
      <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    </head>

    <body>
  
        <!-- Nav Bar Start -->
        <div class="navbar navbar-expand-lg bg-dark navbar-dark">
            <div class="container-fluid">
                <a href="index.html" class="navbar-brand"><img src="img/logo 3.png" ></a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav ml-auto">
                        <a href="index.html" class="nav-item nav-link "><span>Home</span></a>
                    <!--     <a href="about.html" class="nav-item nav-link">About Us</a> -->
                           <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle " href="#" id="navbarDropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          About Us
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown1">
          <a class="dropdown-item" href="background.html">Company Background</a>
          <a class="dropdown-item" href="pick-us.html">Why Pick Us</a>
          <a class="dropdown-item" href="we-do.html">What We Do</a>
          <a class="dropdown-item" href="process.html ">Our Process</a>
        </div>
      </li>
                           <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown2" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Services
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown2">
          <a class="dropdown-item" href="basement.html">Basements</a>
          <a class="dropdown-item" href="whole-house.html">Whole House Reno</a>
          <a class="dropdown-item" href="addition.html">Additions</a>
        </div>
      </li>
                        <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown3" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Resources
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown3">
          <a class="dropdown-item" href="resource-1.html">Articles</a>
          <!-- <a class="dropdown-item" href="resource-2.html">Interactive Project Map</a> -->
        </div>
      </li>
                        <!-- <a href="service.html" class="nav-item nav-link">Services</a> -->
                   <a href="review.html" class="nav-item nav-link">Reviews</a>
                        <a href="contact.php" class="nav-item nav-link">Contact Us</a>
                        <a href="consultation.php" class="nav-item nav-link active">Consultation</a>

                      <a href="tel:+17035704190" class="nav-item nav-link hide-phone">(703) 570 4190</a>

                    
                    </div>
  

                </div>

            </div>
        </div>
        <!-- Nav Bar End -->
<div class=" container-fluid"style="">
    <div class="row hide-container">
      <div class="col">
        <a href="tel:+17035704190"class="hide" ><i class="fas fa-phone-volume " ><span class="mr-2 ml-2">|</span><span class="call">Call</span></i></a>
      </div>
    </div>
  </div>


<section class="process">
    <div class="container">
     <div class="row">
       <div class="col text-center">
            <p class="process-header-heading">Consultation</p>
        <!--  <p class="process-header-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
           </p>   -->
      </div>
     </div>
   </div>
</section>

<section class="work">
    <div class="container">
     <div class="row">
       <div class="col text-center">
            <!-- <p class="work-header-heading">How we work</p> -->
         <p class="work-header-para">Need a consultation? Fill out the form to request an appointment with one of our consultants to learn more about the process and how we can make your dream home a reality.
           </p>  
           <br>
            <?php 
   echo $error;
         echo $recap_error;
    ?>
      </div>
     </div>
     <div class="row ">
      <div class="col text-center">
        <p class="consultation-head">Request for Consultation</p>
        
      </div>
     </div>
   </div>
</section>

<section class="request-form">
   
  <form action="" method="POST" id="my_captcha_form">
      <div class="container form-group pl-lg-5 pr-lg-5" >
    <div class="row ml-lg-5 mr-lg-5" >
      <div class="col ml-5 mr-5">
          <label>Name</label>
      <input type="text"placeholder="Enter your full name"  class="form-control"name="f_name" required>
      </div>
    </div>
      <div class="row ml-lg-5 mr-lg-5 pr-5 pl-5 mt-lg-4 mt-md-4">
      <div class="col-lg-6 col-md-6 col-12">
          <label>Email</label>
      <input type="email"placeholder="Enter your email address"  class="form-control"name="email" required>
      </div>
         <div class="col-lg-6 col-md-6 col-12 mt-sm-4 mt-xs-4 mt-md-0">
          <label>Phone</label>
      <input type="text"placeholder="Enter your phone"  class="form-control"name="phone" required>
      </div>
    </div>
     <div class="row ml-lg-5 mr-lg-5 pr-5 pl-5 mt-lg-4 mt-md-4">
      <div class="col-lg-6 col-md-6 col-12">
          <label>Street</label>
      <input type="text"placeholder="Enter your street name"  class="form-control"name="street" required>
      </div>
         <div class="col-lg-6 col-md-6 col-12 mt-sm-4 mt-xs-4 mt-md-0">
          <label>City</label>
      <input type="text"placeholder="Enter your city"  class="form-control"name="city" required>
      </div>
    </div>
     <div class="row ml-lg-5 mr-lg-5 pr-5 pl-5 mt-lg-4 mt-md-4">
      <div class="col-lg-6 col-md-6 col-12">
          <label>State</label>
      <input type="text"placeholder="Enter your state"  class="form-control"name="state" required>
      </div>
         <div class="col-lg-6 col-md-6 col-12 mt-sm-4 mt-xs-4 mt-md-0">
          <label>Zip code</label>
      <input type="text"placeholder="Enter your zip code"  class="form-control"name="zip" required>
      </div>
    </div>
     <div class="row ml-lg-5 mr-lg-5 mt-lg-4 mt-md-4" >
      <div class="col ml-5 mr-5">
          <label>How can we help you?</label>
      <!-- <input type="text"placeholder="Enter your queries"  class="form-control"name="help"> -->
       <select class="form-control" name="help" id="help" required>
    <option value="" selected disabled>-- select an option --</option>
    <option value="Basement Finishing">Basement Finishing</option>
    <option value="Addition">Addition</option>
    <option value="Garage">Garage</option>
    <option value="Whole Home Remodeling">Whole Home Remodeling</option>
    <option value="Bathroom Remodeling">Bathroom Remodeling</option>
    <option value="Kitchen Remodeling">Kitchen Remodeling</option>
    <option value="Other">Other</option>
  </select>
      </div>
    </div>
     <div class="row ml-lg-5 mr-lg-5 mt-lg-4 mt-md-4" >
      <div class="col ml-5 mr-5">
          <label>How did you hear about us?</label>
      <input type="text"placeholder="Please specify medium"  class="form-control"name="hear" required>
      </div>
    </div>
      <div class="row ml-lg-5 mr-lg-5 mt-lg-4 mt-md-4" >
      <div class="col ml-5 mr-5">
          <label>Comment</label>
          <textarea class="form-control" required name="message" placeholder="Enter your comment"></textarea>
      
      </div>
    </div>
    
     <div class="row ml-lg-5 mr-lg-5 mt-lg-4 mt-md-4" >
      <div class="col ml-5 mr-5">
             <div class="g-recaptcha" data-sitekey="6LfogyApAAAAAFak2oV06gvTS1ndt_sNehDmIpWW"></div>
      
      </div>
    </div>
  </div>
  
  
    <div class="text-center mt-5">
                                    <button class="btn" name="submit" type="submit" id="sendMessageButton">Submit</button>
                                </div>
  </form>

</section>
<!-- project start -->
        <div class="fact ">
              <div class="fact-heading">
                <p class="f-head">Our Gallery</p>
            </div>
        <!--     <div class="fact-para">
                <p class="f-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
            </div> -->
    <div class="container-fluid " style="">
<div class="row" style="">
<div class="col-lg-4 ">

    <div class="hovereffect">
         <a href="#"><img class="img-fluid" src="img/basement.jpeg"></a>
        <div class="overlay">
           <h2>Basements Inspiration Gallery</h2>
           <a class="info" href="gallery-basement.html">View more</a>
        </div>
    </div>
<!-- </div> -->
</div>
<div class="col-lg-4 mt-4 mt-md-0 mt-lg-0">

  <div class="hovereffect">
         <a href="#"><img class="img-fluid" src="img/Services-whole-house.jpeg"></a>
        <div class="overlay">
           <h2>Whole House Inspiration Gallery</h2>
           <a class="info" href="gallery-whole-house.html">View more</a>
        </div>
    </div>
</div>
<div class="col-lg-4 mt-4 mt-md-0 mt-lg-0">

   <div class="hovereffect">
         <a href="#"><img class="img-fluid" src="img/addition.jpeg"></a>
        <div class="overlay">
           <h2>Additions Inspiration Gallery</h2>
           <a class="info" href="gallery-addition.html">View more</a>
        </div>
    </div>
</div>
</div>
    </div>


</div>







<!-- project end -->
<!--   <div class="fact">
              <div class="fact-heading">
                <p class="f-head">New Updates</p>
            </div>
            <div class="fact-para">
                <p class="f-para">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
            </div>
        </div>





     
        <div class=" update">

     
  <form class="form" action="#">
    <div class="form-group">
          <div class="row ">
             <div class="col-lg-4 col-md-4 col-sm-4 col-2">
                 </div>
                 <div class="col-lg-4 col-md-4 col-sm-4 col-8">
      <input type="text" class="form-control"placeholder="Email Address"style="width: 100%;" name="email">
  </div>
       <div class="col-lg-4 col-md-4 col-sm-4 col-2">
        <button type="submit" class="btn btn-default">Subscribe</button>
                 </div>
  </div>

    </div>
    
  </form>


</div> -->


<!--         <div class="container update">
 <div class="row">
     
<div class="col-md-2">
    
</div>
  <form class="form-inline col-md-8" action="#">
    <div class="form-group">
      <input type="text" class="form-control"placeholder="Email Address"style="width: 100%;" name="email">
    </div>
    <button type="submit" class="btn btn-default">Submit</button>
  </form>
  <div class="col-md-2">
    
</div>
   </div>
</div> -->
      
        <!-- Footer Start -->
          <div class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-5">
                              
                                        <div class="footer-newsletter">
                             <a href="index.html" class="brand"><img src="img/logo.png" ></a>
                              <div>
                             <a href="https://www.angi.com/companylist/us/va/mc-lean/stellar-remodels-reviews-10093012.htm"><img src="img/aw1.png" style="width:100px">
                            </a>
                        </div>
                        </div>
                            </div>
                            <div class="col-md-2"></div>
                            <div class="col-md-5">
                                <div class="footer-link">
                                    <h2>Projects</h2>
                                    <!-- <p>Whole House <br> Basements <br> Additionals</p> -->
                                    <a href="whole-house.html" class="fnt">Whole House</a>
                                    <br>
                                    <a href="basement.html" class="fnt">Basements</a>
                                    <br>
                                    <a href="addition.html" class="fnt">Additions</a>
                                    <!-- <br> -->
                                    <!-- <p>Serving NOVA w/ Class A Builders and Trade Licenses</p> -->

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                  <div class="footer-contact">
                                    <h2>Contact Us</h2>
                                    <p><i class="fa fa-envelope"></i><a href ="mailto:contact@stellarremodelsllc.com" style="color:white">contact@stellarremodelsllc.com</a></p>
                                    <p><a href="tel:+17035704190" class="fnt"><i class="fa fa-phone-alt"></i>Call: (703) 570 4190</a></p>
                                    <p><i class="fa fa-map-marker-alt"></i>8300 Greensboro Drive #L1-149 Mclean, VA 22102
</p>
                                  <!--   <div class="footer-social">
                                        <a href=""><i class="fab fa-twitter"></i></a>
                                        <a href=""><i class="fab fa-facebook-f"></i></a>
                                        <a href=""><i class="fab fa-youtube"></i></a>
                                        <a href=""><i class="fab fa-instagram"></i></a>
                                        <a href=""><i class="fab fa-linkedin-in"></i></a>
                                    </div> -->
                                </div>
                    </div>
                </div>
                <div class="row">
                  <div class="col text-center">
                    <p class="foot-note"><i class="fas fa-copyright mr-1"></i>Serving NOVA w/ Class A Builders and Trade Licenses</p> 
                  </div>
                </div>
            </div>
           <!--  <div class="container copyright">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; <a href="#">Your Site Name</a>, All Right Reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <p>Designed By <a href="https://htmlcodex.com">HTML Codex</a></p>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- Footer End -->

        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>
        <script src="lib/counterup/counterup.min.js"></script>
        
        <!-- Contact Javascript File -->
        <script src="mail/jqBootstrapValidation.min.js"></script>
        <script src="mail/contact.js"></script>
 
        <!-- Template Javascript -->
        <script src="js/main.js"></script>
       <script>
document.getElementById("my_captcha_form").addEventListener("submit", function(e) {
    if(grecaptcha.getResponse() === "") {
        alert("Please verify reCAPTCHA.");
        e.preventDefault();
    }
});
</script>

    </body>
</html>
