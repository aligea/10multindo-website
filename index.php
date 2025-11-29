<?php
session_start();
date_default_timezone_set('Asia/Jakarta');



if(isset($_POST['token'])){
	require 'libraries/PHPMailer/PHPMailerAutoload.php';
	include 'XMI.php';

$token = $_SESSION['token'];

	if($_POST['token'] == $token){
		$to = array( '10multindo@gmail.com', 'support@10multi.id');
		$subject = 'Contact from website on ' . date('Y-m-d H:i:s');
		$message = file_get_contents('template-email.html');
		
		$message = str_replace('{{@name}}', $_POST['name'], $message);
		$message = str_replace('{{@email}}', $_POST['email'], $message);
		$message = str_replace('{{@subject}}', $_POST['subject'], $message);
		$message = str_replace('{{@message}}', $_POST['message'], $message);
		
		echo $message;
		XMI::SendMail($to, $subject, $message);
		die();
	}


}

$token = md5(time());
$_SESSION['token'] = $token;
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

<meta name="description" content="PT Sepuluh Multimedia Indonesia is a mobile software devoloper located in Medan, Indonesia. We are developer of Hatch Market, one of amazing game app in Indonesia." />
<meta name="keywords" content="Sepuluh Multimedia, hatch market" />
<title>PT. Sepuluh Multimedia Indonesia</title>



<link rel="image_src" href="img/favicon.png" />
<link rel="icon" type="image/png" href="img/favicon.png" />
<link rel='shortcut icon' type='image/vnd.microsoft.icon' href='img/favicon.png'/>
<link rel="icon" href='img/favicon.png' type="image/x-icon" />
<link rel="shortcut icon" href='img/favicon.png' type="image/x-icon" />



<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="bower_components/animate.css/animate.min.css" rel="stylesheet">
<link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<link href="bower_components/hover/css/hover.css" rel="stylesheet">
<link href="css/main1.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">


  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>


<body>

<section id="main">

<section id="home-section">
<div class="container">
      <nav class="navbar navbar-default">
      <div class="container">
      <div class="row">
      <div class="col-sm-3">
      <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="#"> <img alt="SMI" src="img/logo-kecil.png" id="logo" ></a>
        </div></div>
      <div class="col-sm-9">
      <div id="navbar" class="collapse navbar-collapse">
          <ul class="nav navbar-nav">
             <li><a href="#aboutus">About</a></li>
              <li><a href="http://www.hatchmarket.id/">Service</a></li>
              <li><a href="#contact-us">Contact Us</a></li>
              <li><a href="#support">Support</a></li>
          </ul> 
        </div></div>
      </div>
        
        
      </div>
    </nav>
      
      <div id="wrapper-tagline">
          <div id="tagline" class="animated">
                <h1>SEPULUH</h1>
                <h1>MULTIMEDIA</h1>
                <h1>INDONESIA</h1>
                <h4>&emsp;&emsp;innovating for better experience</h4>
              </div>
      </div>
    </div>
    


</section>

<section id="aboutus"> 

  <div class="container">
  <div class="row">
    <div class="col-md-2"> <img class="img-responsive" id="aboutus1" src="images/about-10.png" alt=""> </div>
    <div class="col-md-5" id="smi"><h6>PT. Sepuluh Multimedia Indonesia is a start-up mobile app developer based in Medan, Indonesia. We believe we have the best team in the game : a group passionate, particular, and proven individuals. We care about each other, our customers and doing great work. By working alongside creative people, we create useful apps that would emmpower and change user's everyday life</h6>
    </div>
    <div class="col-md-5"> <img src="images/au1.jpg" alt="" class="img-responsive" id="aboutus2" > </div>
  </div>
 
  <div class="row">
    <div class="col-md-12">
      <p id="duns">D & B D-U-N-S &reg; Number: 72-768-3273</p>
    </div>
  </div>
 
  
    <div class="row" id="caption">
    	<div class="col-md-6" id="caption-aboutus-left">
        <!--<img src="images/line.png">-->
        <h6>What's our story?<hr>We are an assembled team of computer whizzes, design matters and development geniuses. In 2016, SMI was born to satisfy our aspiration of creating great mobile apps that people would play for the entertaiment and experience.</h6>
        </div>
      	<div class="col-md-6" id="caption-aboutus-right"> 
        <h6>What drives us? <hr> Creating apps! We are passionate about building useful apps that people will use, apps that make money and apps that top the charts</h6>
       <!-- <img id="line2" src="images/line2.png">--> </div>
    </div>
  
 
  <div class="row">
    <div class="col-md-4"> <img class="img-responsive" src="images/au2.jpg" id="aboutus3"> </div>
    <div class="col-md-4" id="caption-aboutus-bottom">
    <h6>Our Social Responsibilty<hr> We are dedicated to making positive contributions to the society and undertake initiatives such as giving financial support to pioneering, frontline organisations that otherwise have little hope of conventional funding. We partner with communities to provide long-term opportunities across education, health and sustainability. By working directly with communities in need, we forge genuine relationships and understand the issues our communities face.</h6></div>
  	<div class="col-md-4" id="caption-aboutus-bottom2"><h6>Our Values<hr>Fun - Our Job is to create entertaiment for user's enjoyment. We genuinely love what we do and we have fun doing it! <br> Relationship - We are all part of one big family we believe that relationships are built it on deep trust and mutual respect with our communities, customers, partners, and team members. <br> Entrepreneurial - We are visionary, passionate and fearless. We are determined to achieve our mission, to continue to do things differently and to never give up.</h6>
    </div>
  </div>

</div>
</section>
<section id="contact-us">
  <div class="container">
    <div class="row" id="contact-us-title">
      <div class="col-md-12">
        <h1>
          <p style="color:#000">Contact Us</p>
        </h1>
      </div>
    </div>
    <div id="contact_us">
      <div class="row">
        <div class="col-sm-6">
          <form id="main-contact-form" name="contact-form" method="post" onSubmit="return false;">
          <input type="hidden" name="token" id="token" value="<?php echo $_SESSION['token']; ?>">
            <div class="form-group">
              <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="form-group">
              <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="form-group">
              <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>
            <div class="form-group">
              <textarea name="message" id="message" class="form-control" rows="4" placeholder="Enter Your Message" required></textarea>
            </div>
            <div class="form-group">
              <button type="submit" class="btn-submit">Send Now</button>
            </div>
          </form>
        
        <div class="alert alert-success" role="alert" id="message-alert" style="display:none;">Thank you. Your message have been sent.</div>
        </div>
        <div class="col-sm-6">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d995.4952120042016!2d98.69691032916458!3d3.591866599836639!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131a5c735ef5b%3A0xc24274d36d3170ca!2sJl.+Badak+No.31%2C+Pandau+Hulu+II%2C+Medan+Area%2C+Kota+Medan%2C+Sumatera+Utara+20233!5e0!3m2!1sen!2sid!4v1478859349883" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe> 
        
        <address>
  <strong>Sepuluh Multimedia Indonesia, PT.</strong><br>
  31 - Jl. Badak, Kota Medan<br>
  North Sumatera 20211<br>
  <abbr title="Phone">P:</abbr> (62)(61) 452-4102
</address>

        
        </div>
      </div>
    </div>
    
    
  </div>
</section>
<section id="support-section"> 

  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Modal Header</h4>
        </div>
        <div class="modal-body">
          <p>Some text in the modal.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>

  <div class="carousel-inner">
      <div style="text-align:center;margin:20px;">
        <div style="font-size:20px;font-weight:bold;line-height:30px;border:1px solid #fff;padding:10px 20px;color:#fff;margin:0 25%;	">PT. SEPULUH MULTIMEDIA INDONESIA</div>
      </div>
    
    <div class="row" id="support-row">
      <div class="col-sm-3">
        <!--<h5>
         FAQ
        </h5>
        <h5><br>
          TERMS OF SERVICE</h5>-->
      </div>
      <div class="col-sm-6" id="sosmed" align="center">
        <ul>
          <li> <a class="hvr-float-shadow"  href="https://www.facebook.com/hatchmarket/"><i class="fa fa-facebook fa-2x"></i></a></li>
          <li> <a class="hvr-float-shadow"  href="https://www.instagram.com/hatchmarket.id/"><i class="fa fa-instagram fa-2x"></i></a> </li>
          <li> <a class="hvr-float-shadow"  href="https://www.twitter.com/hatchmarketid/"><i class="fa fa-twitter fa-2x"></i></a> </li>
          <li> <a class="hvr-float-shadow"  href="#"><i class="fa fa-google-plus fa-2x"></i></a></li>
        </ul>
      </div>
      <div class="col-sm-3" id="right">
        <!--<h5>JOBS</h5>
        <h5><br>
          PRIVACY POLICY</h5>-->
      </div>
    </div>
  </div>
  
</section>

<div id="foter">
  <p id="footer-smi">&copy; 2016 PT. SEPULUH MULTIMEDIA INDONESIA <br> ALL RIGHTS RESERVED</p>
</div>

</section>
<!--<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=true"></script> -->
<script type="text/javascript" src="bower_components/jquery/dist/jquery.min.js"></script> 
<!--<script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.4.1.min.js"></script> -->
<script type="text/javascript" src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script> 
<script type="text/javascript" src="js/script.js"></script>
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/581c1fcc18d9f16af0268b3f/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

</body>
</html>