<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Verdanixcelt . Your request has been accepted!</title>
        <meta property="og:title" content="Verdanixcelt . Your request has been accepted!" />
        <meta property="og:image" content="logo-white.svg"/>
        
        <meta property="og:description" content="Verdanixcelt . Your request has been accepted!">
        <meta name="description" content="Verdanixcelt . Your request has been accepted!">
        <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400..700&display=swap" rel="stylesheet">
        

        <link rel="shortcut icon" href="logo-white.svg" type="image/x-icon">


      
        
        </head>

        <body>
            


            <div class="topLand">
                <div class="topLand-container">
                    <div class="topLand-block">
                        <div class="topLand-logo">
                            <a class="logo" href="./">
                                Verdanixcelt
                                <img src="logo-white.svg" alt="">
                            </a>
                        </div>
                    </div> 
                    <nav class="topLand-nav">
                        <ul class="topLand-menu-links">
                            <li class=""><a href="./">Home</a></li>
                            <li class=""><a href="./#ab">About us</a></li>
                            
                        </ul> 
                    </nav> 
                </div>
            </div>
           
            <div class="topLand-contenta">
                <div class="topLand-contenta-bg"></div>
                <div class="topLand-contenta-content">
                    <div class="topLand-contenta-content-bg"></div>
                    <div class="topLand-contenta-content-inner">
                        <h2 class="topLand-contenta-content-title">
                            Welcome to Verdanixcelt, your trusted partner in professional landscaping and property enhancement. We specialize in transforming outdoor spaces into beautiful, functional environments tailored to your needs. Whether it's a residential garden or a commercial property, our expert team is here to bring your vision to life with quality and care.
                        </h2>
                        <div class="topLand-contenta-content-buttons">
                            
                        </div>
                    </div> 
                </div> 
            </div>

            


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-img__carouselcx{
		margin: 0px;
		padding: 0px;
		font-family: 'El Messiri', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 345px 0px;
	}
	.bodyClass1-img__carouselcx{
		background: #fffaf6;
		color: #000000;
	}
	.bodyClass2-img__carouselcx{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-img__carouselcx{
		background: #fff;
		color: #111;
	}
	.wrapage-block-img__carouselcx{
		background-size: 100%;
		width: 100%;
	}
	.box_main-img__carouselcx{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-img__carouselcx h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-img__carouselcx p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-img__carouselcx{
		text-align: center;
	}
	.mainBlock-img__carouselcx ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-img__carouselcx ul>li span{
		font-weight: bold;
	}
	.mainBlock-img__carouselcx{
		max-width: 1032px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 10px;
	}
	.mainBlock-img__carouselcx .cBlock-img__carouselcx{
		text-align: center;
	}

	.bodyClass3-img__carouselcx .mainBlock-img__carouselcx{
		background: none;
		border-top: 2px solid #e4bad4;
		border-bottom: 2px solid #e4bad4;
	}
	.bodyClass2-img__carouselcx .mainBlock-img__carouselcx{
		background: #220E24;
		color: #fff !important;
		box-shadow: 0px 0px 10px #220E24;
	}
	.bodyClass2-img__carouselcx .mainBlock-img__carouselcx p{
		color: #fff !important;
	}
	.bodyClass1-img__carouselcx .mainBlock-img__carouselcx{
		background: #E3E500;
		color: #000000;
		border-left: 5px solid #070739;
	}
	.bodyClass1-img__carouselcx .mainBlock-img__carouselcx p{
		color: #000000 !important;
	}
	.order-img__carouselcx{
		font-size: 20px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-img__carouselcx p{
			padding: 0px 15px;
		  }
		  .box_main-img__carouselcx h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-img__carouselcx{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-img__carouselcx{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-img__carouselcx" id="mainWrapp-img__carouselcx">


	<div class="wrapage-block-img__carouselcx">
		<div class="box_main-img__carouselcx">
			<div class="mainBlock-img__carouselcx">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-img__carouselcx">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



                    <div class="land-copy-area">
                        <div class="land-copy-area-poli">
                            <a href="privacyPolicy.html">Privacy policy</a>
                            <a href="terms-of-service.html">Terms & Conditions</a>
                            <a href="legal-disclaimer.html">Disclaimer</a>
                        </div>
                        <div class="land-copy-area-text">
                            <div> © <span>2026</span> Verdanixcelt. </div>
                        </div>
                    </div>
                    


                    
                    <style>
                        :root {
                            --color-1:#257A3E;
                            --color1: #b70000; 
                            --color2: #0e0707;
                            --color3: #14074c;
                            --color4: #ACA22E;
                            --color6: #FF6F91;
                            --color7: #780cba;
                            --color8: #E07250;
                            --color9: #bda483;
                        }

                        body{
                            direction: ltr;
                            font-family: 'Tajawal', sans-serif !important;
                            font-size: 18px;
                            margin: 0;
                            padding: 0;
                            line-height: 1.5;
                        }

                        img{
                            max-width: 100%;
                        }

                        ul{
                            list-style: none;
                            margin: 0;
                            padding: 0;
                        }

                        a {
                            text-decoration: none;
                        }

                        h4.all-titla {
                            font-weight: 700;
                            font-size: 20px;
                            text-transform: uppercase;
                            letter-spacing: .3em;
                            color: var(--color-1);
                            margin-top: -60px;
                            margin-left: 40px;
                            z-index: 1;
                            position: relative;
                        }

                        ul.topLand-menu-links{
                            display: flex;
                            gap: 18px;
                        }

                        .topLand {
                            z-index: 100;
                            background-color: transparent;
                            width: 100%;
                            position: absolute;
                            padding: 14px 0;
                        }

                        .topLand-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 18px;
                        }

                        .topLand-logo a.logo{
                            color: #fff;
                            display: flex;
                            align-items: center;
                            gap: 40px;
                        } 

                        .topLand-logo a img{
                            width: 40px;
                            height: 40px;
                            object-fit: contain;
                        }

                        .topLand-nav ul li a{
                            font-size: 20px;
                            font-weight: 700;
                            color: #fff;
                            transition: .5s;
                        }

                        .topLand-nav ul li a:hover{
                            color: var(--color-1);
                        }

                        .topLand-contenta {
                            --content-padding-top: 20vh;
                            z-index: 3;
                            background-color: #1C1C24;
                            width: 100%;
                            overflow: hidden;
                            position: relative;
                        }

                        .topLand-contenta-bg {
                            display: block;
                            background-image: url(assets/img/background_q800.webp);
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: cover;
                            height: 100vh;
                            width: calc(50% - 15vw);
                            position: absolute;
                            top: 0;
                            right: 0;
                            bottom: 0;
                            left: auto;
                        }
                        .topLand-contenta-bg::before {
                            display: block;
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            width: 100%;
                            height: 100%;
                            background: #000;
                            pointer-events: none;
                            opacity: .5;
                        }
                        .topLand-contenta-bg::after {
                            display: block;
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            width: 100%;
                            height: 100%;
                            background: linear-gradient(0deg, #000 15%, rgba(0, 0, 0, 0) 100%);
                            pointer-events: none;
                            opacity: .3;
                        }
                        .topLand-contenta-content {
                            z-index: 2;
                            align-items: flex-end;
                            color: #fff;
                            padding-top: 20vh;
                            position: relative;
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                        }
                        .topLand-contenta-content-inner{
                            padding: 150px 0;
                            margin-bottom: 150px;
                        }
                        .topLand-contenta-content-bg {
                            display: block;
                            background-image: url(assets/img/background_q801.webp);
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: cover;
                            width: 500px;
                            height: 550px;
                            position: absolute;
                            top: 22vh;
                            right: 8.2rem;
                            bottom: 9.6rem;
                            left: auto;
                            opacity: 0.6;
                        }
                        .topLand-contenta-content-bg::before {
                            display: block;
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            width: 100%;
                            height: 100%;
                            background: linear-gradient(90deg, #000 20%, rgba(0, 0, 0, 0) 100%);
                            pointer-events: none;
                            opacity: 0;
                        }
                        .topLand-contenta-content-title {
                            font-weight: 700;
                            font-size: 45px;
                            line-height: 1.227;
                            color: #fff;
                            padding-top: 70px;
                            padding-right: 10vw;
                            margin-top: 0;
                            position: relative;
                        }
                        .topLand-contenta-content-title::before {
                            display: block;
                            content: "";
                            height: 2px;
                            width: 7.2rem;
                            background-color: var(--color-1);
                            position: absolute;
                            top: 0;
                            left: 4px;
                        }
                        
                        .land-about{
                            padding: 90px 0;
                        }

                        .land-about-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 18px;
                        }

                        .land-about-main{
                            width: 100%;
                            padding-top: calc(2.5 * calc(3.2rem * 1 ));
                            margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                            position: relative;
                        }

                        .land-about-main::before {
                            content: attr(data-num);
                            font-weight:700;
                            font-size: 8em;
                            letter-spacing: -0.03em;
                            line-height: 1;
                            color: #e0dfde;
                            position: absolute;
                            top: 0;
                            left: 2.2rem;
                        }

                        .land-about-content-text{
                            width: 100%;
                            font-size: 22px;
                            font-weight: 700;
                            color: #080101;
                            padding: 25px 0;
                        }

                        .land-benef-main{
                            width: 100%;
                            padding-top: 14px;
                            margin-bottom: 25px;
                            position: relative;
                            display: flex;
                            flex-flow: row wrap;
                            counter-reset: ctr;
                        }

                        .land-benef-main .land-benef-num::before {
                            content: counter(ctr, decimal-leading-zero) ".";
                            counter-increment: ctr;
                            display: block;
                            font-weight: 700;
                            font-size: 1.25em;
                            line-height: 1;
                            color: var(--color-1);
                            margin-bottom: calc(0.25 * calc(3.2rem * 1 ));
                        }

                        .land-benef-block{
                            width: 50%;
                            display: flex;
                        }

                        .land-benef-text p{
                            font-size: 18px;
                            color: #080101;
                        }


                        .land-main-goods{
                            padding: 90px 0;
                            background-color: #f7f5f5;
                        }

                        .land-main-goods-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 18px;
                        }

                        .land-main-goods-main{
                            width: 100%;
                            padding-top: calc(2.5 * calc(3.2rem * 1 ));
                            margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                            position: relative;
                        }

                        .land-main-goods-main::before {
                            content: attr(data-num);
                            font-weight: 700;
                            font-size: 8em;
                            letter-spacing: -0.03em;
                            line-height: 1;
                            color: #e0dfde;
                            position: absolute;
                            top: 0;
                            left: 2.2rem;
                        }

                        .land-main-goods-block div{
                            font-size: 18px;
                            color: #080101;
                        }

                        .land-main-goods-image,.land-main-goods-block{
                            width: 100%;
                        }

                        .land-main-goods-main-inner{
                            display: flex;
                            flex-direction: column-reverse;
                            padding: 40px 0;
                        }

                        .land-main-goods-image img{
                            width: 100%;
                            object-fit: contain;
                            height: 434px;
                        }

                        .land-main-goods-block div ul{
                            list-style: disc !important;
                        }

                        .land-main-goods-price{
                            font-size: 20px;
                            font-weight: 800;
                            color: var(--color-1);
                            display: flex;
                            justify-content: center;
                        }

                        .land-gallery{
                            padding: 90px 0;
                            background-color: #161616;
                        }

                        .land-gallery-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 18px;
                        }

                        .land-gallery-main{
                            width: 100%;
                            padding-top: calc(2.5 * calc(3.2rem * 1 ));
                            margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                            position: relative;
                        }

                        .land-gallery-main::before {
                            content: attr(data-num);
                            font-weight: 700;
                            font-size: 8em;
                            letter-spacing: -0.03em;
                            line-height: 1;
                            color: #2c2c2c;
                            position: absolute;
                            top: 0;
                            left: 2.2rem;
                        }

                        .land-gallery-main-change{
                            display: flex;
                            flex-direction: column-reverse;
                        }

                        .land-gallery-inner {
                            display: grid;
                            grid-gap: 10px;
                            grid-template-columns: repeat(4, 1fr);
                            grid-auto-rows: minmax(100px, 350px);
                            padding: 50px 0;
                        }

                        .land-gallery-item:nth-child(-n+2) { 
                            grid-column: span 2;
                        }

                            .land-gallery-item {
                                overflow:hidden;
                                border: 2px solid #fff;
                                position:relative;
                            }
                            
                            .land-gallery-item img {
                                width:100%;
                                height:100%;
                                object-fit:cover;
                                transition:1s;
                                transition-delay:.2s;
                                opacity:.6;
                            }

                            .land-gallery-item:hover  img {
                                transform:scale(1.4);
                                opacity:1;
                            }
                        

                        .land-partner{
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                padding-top: 40px;
                        }

                        .land-partner-inner{
                                display: flex;
                                flex-flow: row wrap;
                                justify-content: space-between;
                        }

                        

                        .partner-box{
                                display: block;
                                padding: 40px 0;
                                transition: all 0.5s cubic-bezier(0.215, 0.61, 0.355, 1);
                                border: solid #fff;
                                border-width: 1px;
                                text-align: center;
                                box-sizing: border-box;
                                width: 25%;
                                background: #383636;
                        }

                            .partner-box:focus, .partner-box:hover {
                                background-color: #484646;
                            }

                            .partner-box:focus img, .partner-box:hover img {
                                opacity: 1;
                            }

                            .partner-box img {
                                margin: 0;
                                transition: all 0.5s cubic-bezier(0.215, 0.61, 0.355, 1);
                                opacity: .5;
                                width: 100%;
                                height: 50px;
                                object-fit: contain;
                            }

                            .land-testi{
                                padding: 45px 0 0 0;
                            }                                                          

                            .land-testi-container{
                                width: 80%;
                                margin: 0 auto;
                                display: flex;
                                flex-flow: row wrap;
                                align-items: center;
                                gap: 18px;
                            }

                            .land-testi-main{
                                width: 100%;
                                margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                                position: relative;
                            }

                            .land-testi-main::before {
                                content: attr(data-num);
                                font-weight: 700;
                                font-size: 8em;
                                letter-spacing: -0.03em;
                                line-height: 1;
                                color: #e0dfde;
                                position: absolute;
                                top: 0;
                                left: 2.2rem;
                            }

                            .land-testi-main-inner{
                                display: flex;
                                padding-top: 40px;
                                justify-content: center;
                                align-items: center;
                            }

                            .land-testi-block{
                                width: 50%;
                                padding: 50px 18px 14px 18px;
                                margin: 18px;
                                flex: 1;

                                background: #383636;
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                            }

                            .land-testi-box{
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                text-align: center;
                                gap: 18px;
                            }    

                        .land-testi-box img{
                            width: 60px;
                            height: 60px;
                            object-fit: contain;
                            border-radius: 15px;
                        }

                        .land-testi-fio h2{
                                font-size: 20px;
                                font-weight: 800;
                                color: var(--color-1);
                                padding: 0;
                                margin: 0;
                        }

                        .land-testi-fio h5{
                                font-size: 18px;
                                font-weight: 7000;
                                color: #fff;
                                padding: 0;
                                margin: 0;
                            }

                            .land-testi-block p{
                                font-size: 16px;
                                color: #fff;
                            }

                            .land-footer {
                                padding: 90px 0;
                                background-color: #f7f5f5;
                            }
                                        
                            .land-footer-container{
                                width: 80%;
                                margin: 0 auto;
                                display: flex;
                                flex-flow: row wrap;
                                align-items: center;
                                gap: 18px;
                            }

                            .land-footer-main{
                                width: 100%;
                                padding-top: calc(2.5 * calc(3.2rem * 1 ));
                                margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                                position: relative;
                            }

                            .land-footer-main::before {
                                content: attr(data-num);
                                font-weight: 700;
                                font-size: 8em;
                                letter-spacing: -0.03em;
                                line-height: 1;
                                color: #e0dfde;
                                position: absolute;
                                top: 0;
                                left: 2.2rem;
                            }

                            .land-footer-inner{
                                width: 100%;
                            }

                            .land-footer-forma {
                                background: #000 none repeat scroll 0 0;
                                box-shadow: 0 0 30px 0px rgba(0, 0, 0, 0.1);
                                padding: 40px;
                            }

                            .land-footer-forma-polya label{
                                color: var(--color-1);
                            }

                            .land-footer-forma .form-check label{
                                color: #ffff;
                            }

                            .land-footer-forma .land-footer-forma-polya{
                                text-align: left;
                                display: flex;
                                flex-direction: column;
                                gap: 14px;
                                padding-top: 25px;
                            }

                            .land-footer-forma .input-inputcomponent-section{
                                border: 1px solid #eee;
                                border-radius: 5px;
                                color: #333;
                                height: 45px;
                                padding: 14px 18px;
                                transition: all 0.3s ease 0s;
                            }

                            .land-footer-forma .textarea-inputcomponent-section{
                                border: 1px solid #eee;
                                border-radius: 5px;
                                box-shadow: none;
                                color: #333;
                                padding: 14px 18px;
                                height: 100px;
                            }

                            .land-footer-forma .form-check{
                                align-items: flex-start;
                                text-align: left;
                                padding: 18px 0;
                            }

                            .land-footer-forma .form-check a{
                                color: var(--color-1);
                            }

                            .land-footer-block-adrI{
                                width: 100%;
                                display: flex;
                                flex-direction:  row-reverse;
                                padding: 40px 0;
                                align-items: center;
                                justify-content: center;
                                gap: 18px;
                            }

                            .land-footer-contac-adr, .land-footer-contac-mapa{
                                width: 50%;
                            }

                            .land-footer-contac-adr{
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                align-items: center;
                                text-align: center;
                                gap: 18px;
                            }

                            .land-footer-contac-adr-text span, .land-footer-contac-adr-text span a{
                                font-size: 18px;
                                font-weight: 700;
                                transition: .5s;
                                color: #080101;
                            }

                            .land-footer-contac-adr-text span a:hover{
                                color: var(--color-1);
                            }

                            .land-footer-btn{
                                padding-top: 14px;
                            }

                            .land-copy-area{
                                width: 100%;
                                border-top: 1px solid #dcdbda;
                                margin-top: 18px;
                                padding-top: 18px;
                            }

                            .land-copy-area-poli{
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                flex-wrap: wrap;
                                gap: 25px;
                                padding: 14px 0;
                            }

                            .land-copy-area-poli a{
                                font-size: 18px;
                                transition: .5s;
                                color: #080101;
                            }

                            .land-copy-area-poli a:hover{
                                color: var(--color-1);
                            }

                            .land-copy-area-text{
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 18px;
                                color: #080101;
                                padding-bottom: 25px;
                                text-align: center;
                            }

                            .section-p{
                                padding: 84px 84px !important;
                                overflow: hidden;
                                color: #000;
                                padding: 70px 0;
                                position: relative;
                                }

                                .section-p .section-p-container{
                                    overflow: hidden;
                                    word-break: break-all;
                                    position: relative;
                                    z-index: 1;
                                    flex-direction: column;
                                }

                                .section-p h1.section-p-name{
                                    font-size: 24px;
                                    font-weight: 800;
                                    color: #000;
                                }

                                .section-p h1,h2,h3{
                                    font-size: 19px;
                                    font-weight: 800;
                                    color: #000;
                                }

                                .section-p  a{
                                    text-decoration: underline;
                                    color: #000 !important;
                                }

                                .section-p ol li {
                                    color: #000 !important;
                                }

                                .section-p ul{
                                    list-style: disc !important;
                                }


                            .button-1 {
                                background-color: transparent;
                                color: var(--color9) !important;
                                border: 4px solid var(--color6) !important;
                                text-align: center;
                                font-size: 17px;
                                font-weight:700;
                                border-radius: 0;
                                position: relative;
                                padding: 5px 5px;
                            }
                            .button-1::before,.button-1::after {
                                content: '';
                                position: absolute;
                                width: 20px;
                                height: 4px;
                                background-color:#000 !important;
                                transform: skewX(50deg);
                                transition: .5s;
                            }
                            .button-1::before {
                                top: -4px;
                                left: 10%;
                            }
                            .button-1::after {
                                bottom: -4px;
                                right: 10%;
                            }
                            .button-1:hover {
                                color: var(--color4);
                            }
                            .button-1:hover.button-1::before{
                                left: 80%;
                            }
                            .button-1:hover.button-1::after{
                                right: 80%;
                            }

                            .button-2 {
                                background-color: transparent;
                                color: var(--color8);
                                border: 4px solid var(--color8);
                                text-align: center;
                                font-size: 17px;
                                font-weight: 700;
                                border-radius: 0;
                                position: relative;
                                transition: .5s;
                                padding: 14px 14px;
                            }

                            .button-2::before {
                                content: '';
                                position: absolute;
                                background: var(--color6);
                                width:0px;
                                height: 42px;
                                left: 0;
                                top: 0;
                                transition: .5s;
                                z-index: -1;
                            }
                            .button-2::after {
                                content: '';
                                position: absolute;
                                background: var(--color6);
                                width:0px;
                                height: 42px;
                                right:0;
                                top: 0;
                                z-index: -1;
                                transition: .5s
                            }
                            .button-2:hover {
                                color:#f0e3ff;
                                border-radius: 0 20px 0 20px;
                                border: 4px solid var(--color6);
                            }
                            .button-2:hover.button-2::before{
                                width: 100px;
                                border-radius: 0 0 0 10px;
                            }
                            .button-2:hover.button-2::after{
                                width: 100px;
                                border-radius: 0 10px 0 0;
                            }

                            .button-3 {
                                font-size: 17px;
                                padding: 14px;
                                text-align: center;
                                color: #000;
                                font-weight: 700;
                                cursor: pointer;
                                display: inline-block;
                            }

                                .button-3 {
                                    background-color: transparent;
                                    border: 3px solid var(--color6);
                                    border-radius: 50px;
                                    -webkit-transition: all .15s ease-in-out;
                                    transition: all .15s ease-in-out;
                                    color: var(--color6);
                                }
                                    .button-3:hover {
                                    box-shadow: 0 0 10px 0 var(--color6) inset, 0 0 20px 2px var(--color6);
                                    border: 3px solid var(--color6);
                                }

                                .button-4 {
                                    padding: 14px;
                                    font-size: 17px;
                                    text-align: center;
                                    color: #000;
                                    font-weight: 700;
                                    cursor: pointer;
                                    display: inline-block;
                            }

                                .button-4 {
                                    color: #fff;
                                    border: 3px solid var(--color8);
                                    background-image: -webkit-linear-gradient(30deg, var(--color8) 50%, transparent 50%);
                                    background-image: linear-gradient(30deg, var(--color8) 50%, transparent 50%);
                                    background-size: 500px;
                                    background-repeat: no-repeat;
                                    background-position: 0%;
                                    -webkit-transition: background 300ms ease-in-out;
                                    transition: background 300ms ease-in-out;
                                }
                                .button-4:hover {
                                    background-position: 100%;
                                    color: var(--color8);
                                }

                                .button-5 {
                                    padding: 14px;
                                    font-size: 17px;
                                    text-align: center;
                                    color: #000;
                                    font-weight: 700;
                                    cursor: pointer;
                                    display: inline-block;
                            }

                                .button-5 {
                                    border: 2px solid var(--color8);
                                    background-color: var(--color8);
                                    border-radius: 20px;
                                    color: #fff;
                                    transition: .3s;
                                }
                                .button-5:hover {
                                    box-shadow: 8px 8px var(--color8);
                                    transition: .3s;
                                }


                                .liStil {
                                    list-style: disc;
                                    margin: 0 18px;
                                    padding:  10px 0;
                                }
                        


                        @media(max-width: 1200px){
                            .topLand-contenta-content-bg{
                                width: 400px;
                                height: 450px;
                                right: 10px;
                            }
                        

                        }

                    
                        @media(max-width: 992px){
                        .land-gallery-inner{
                                grid-template-columns: repeat(2, 2fr);
                        }

                            .land-testi-main-inner{
                                flex-direction: column !important;
                        }

                        .land-testi-block{
                            width: 100%;
                        }

                        .land-footer-block-adrI{
                            flex-direction: column !important;
                        }

                        .land-footer-contac-adr, .land-footer-contac-mapa{
                            width: 100% !important;
                            padding: 20px 0;
                        }

                        .topLand-container{
                            flex-direction: column !important;
                        }

                        ul.topLand-menu-links{
                                flex-wrap: wrap !important;
                                align-items: center !important;
                                justify-content: center !important;
                        }

                        
                        .land-benef-block{
                                width: 100%;
                            }
                        }

                        @media (max-width: 768px) {
                            .land-gallery-inner{
                                grid-template-columns: repeat(1, 1fr);
                        }
                        .land-gallery-item:nth-child(-n+2) {
                                grid-column: span 1;
                            }

                            .partner-box{
                                width: 50%;
                            }


                            .topLand-contenta-content-title{
                                font-size: 27px;
                                padding-right: 0;
                            }

                            .topLand-contenta-content-bg{
                                width: 400px;
                                height: 450px;
                                right: -74px;
                            }
                        
                        }

                        @media (max-width: 600px){
                            .section-p {
                                padding: 40px 40px !important;
                            }
                        }

                        @media (max-width: 576px){
                        
                            .partner-box{
                                width: 100% !important;
                            }

                        button{
                            width: 100%;
                        }
                        
                    }

                        @media (max-width: 425px){
                            .partner-box{
                                width: 100%;
                            }

                            .land-main-goods-image img{
                                height: 156px;
                            }

                            .topLand-contenta-content-bg{
                                width: 300px;
                                height: 450px;
                            }

                            .topLand-contenta-content-inner{
                                margin-bottom: 0;
                            }
                        }

                        @media (max-width: 375px){
            
                            .section-p {
                                padding: 30px 30px !important;
                            }
                        }
                                    


                    </style>

                    

</body>
</html>
