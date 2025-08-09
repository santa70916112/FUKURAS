<?php 
    get_header();
?>

    <script>
        function myFunction(x) {
            x.classList.toggle("change");
        }
    </script>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TMXP3H53" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <header id="header" class="header-back">
        <div class="headerContent top-header-div">
            <h1 class="headerLogo">
                <a href="">
                    <span>業界15年のキャリアを通じて培った提案力</span>
                    <img class="headerLogoImage" src="<?php echo get_stylesheet_directory_uri(); ?>/images/headerLogo.png" alt="株式会社FUKURAS">
                </a>
            </h1>
            <div id="nav_content" class="headerNav">
                <ul>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/corporation">法人のお客様</a>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/individual">個人のお客様</a>
                    <li class="linkedList"><a href="">強み</a>

                    </li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/company">会社概要</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/recruit">採用情報</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/contact">お問い合わせ</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/fukuras.co.jp/post">ブログ</a></li>
                </ul>
                <a href="" class="instaLink sp">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Insta_gradient.svg" alt="">
                </a>
            </div>
            <div class="headerLink top-header pc">
                <a href="" class="instaLink">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/camera-black.png" alt="">
                </a>
                <a href="" target="_blank" class="headerLineLink top-header-icon pc rounded-icon">
                    <div class="top-header header-icon-button">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="">
                        <p>無料相談</p>
                    </div>
                </a>
                <a href="" class="rounded-icon headerDocumentLink top-header-icon pc">
                    <div class="top-header header-icon-button"><img class="document-icon-add"
                            src="<?php echo get_stylesheet_directory_uri(); ?>/images/document.png">資料請求</div>
                </a>
            </div>
            <button id="nav-open" class="hamburgerBtn sp container" onclick="myFunction(this)">
                <span class="bar1"></span>
                <span class="bar2"></span>
                <span class="bar3"></span>
            </button>
        </div>
    </header>

    <main>
        <section>
            <div class="bana">
                <div class="circle-left">
                    <div class="small-circle-left">
                        <div class="small-circle"></div>
                        <p>法人のお客様</p>
                    </div>
                    <div class="small-div"></div>
                </div>
                <img class="bana-mark-img" src="<?php echo get_stylesheet_directory_uri(); ?>/images/bana.png" alt="">
            </div>
            <div class="direct-points-div-PC">
                <img class="direct-points" src="<?php echo get_stylesheet_directory_uri(); ?>/images/direct-points.png" alt="">
                <div>
                    <div class="shadow">
                        <p style="font-size: 200%; ">持続可能な社会の実現</p>
                        <p style="font-size: 25px;">は</p>
                        <div class="parallelogram-shadow-text">FUKURAS</div>
                        <p style="font-size: 25px;">と</p>
                        <p style="font-size: 200%;">共に</p>
                    </div>
                    <div class="direct-text-div">
                        <div class="direct-points-text">
                            <p class="direct-points-small-txt">当社は、</p>
                            <p class="direct-points-big-txt">自然エネルギー事業の専門家</p>
                            <p class="direct-points-small-txt">として、電気代の削減など、</p>
                        </div>
                        <div class="direct-points-text">
                            <p class="direct-points-big-txt">課題解決のパートナー</p>
                            <p class="direct-points-small-txt">となります。</p>
                        </div>
                    </div>
                    <div>
                        <div class="direct-points-text">
                            <p class="direct-points-small-txt">PPA事業や脱炭素社会の実現など、</p>
                            <p class="direct-points-big-txt">自然エネルギーに関わる事業に</p>
                        </div>
                        <p class="direct-points-small-txt">ついてお気軽にご相談お問い合わせください。</p>
                    </div>
                </div>
            </div>
            <div class="direct-points-div-SP">
                <div class="direct-points-div-SP-img">
                    <img class="direct-points" src="<?php echo get_stylesheet_directory_uri(); ?>/images/direct-points.png" alt="">
                    <div class="shadow-sp">
                        <div style="display: flex; align-items: baseline;">
                            <p style="font-size: 170%; ">持続可能な社会の実現</p>
                            <p style="font-size: 120%;">は</p>
                        </div>
                        <div style="display: flex; align-items: baseline;">
                            <div class="parallelogram-shadow-text">FUKURAS</div>
                            <p style="font-size: 120%;">と</p>
                            <p style="font-size: 170%;">共に</p>
                        </div>
                    </div>
                </div>
                <div class="direct-text-div-sp">
                    <div>
                        <div class="direct-points-text">
                            <p class="direct-points-small-txt-sp">当社は、</p>
                            <p class="direct-points-big-txt-sp">自然エネルギー事業の専門家</p>
                            <p class="direct-points-small-txt-sp">として、電気代の削減など、</p>
                        </div>
                        <div class="direct-points-text">
                            <p class="direct-points-big-txt-sp">課題解決のパートナー</p>
                            <p class="direct-points-small-txt-sp">となります。</p>
                        </div>
                    </div>
                    <div>
                        <div class="direct-points-text">
                            <p class="direct-points-small-txt-sp">PPA事業や脱炭素社会の実現など、</p>
                            <p class="direct-points-big-txt-sp">自然エネルギーに関わる事業に</p>
                        </div>
                        <p class="direct-points-small-txt-sp">ついてお気軽にご相談お問い合わせください。</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="our_strength_div">
            <img class="our_strength" src="<?php echo get_stylesheet_directory_uri(); ?>/images/our strenths.png" alt="">
            <div class="our_strength_right">
                <div class="our_strength_txt">
                    <div class="slash-mark">
                        <p class="slash-character-size">気軽に相談できる！</p>
                        <div class="slash-mark-main">
                            <p class="slash-size">\</p>
                            <p class="slash-character">自然エネルギー事業のパートナー</p>
                            <p class="slash-size">/</p>
                        </div>
                    </div>
                    <img class="img-person slash-img-person" src="<?php echo get_stylesheet_directory_uri(); ?>/images/persons.png" alt="">
                </div>
                <div class="our_strength_right_small_txt">当社は、太陽光業界に精通し専門的な立場から、ベストなプランのご提案が可能です。<br>
                    脱炭素社会・SDGsへの取り組みなど、社会に対して、企業に求められることは年々変<br>
                    化しています。「社会貢献をしたい、非常時の対策をしたい。」でも、何から始めたら<br>
                    良いかわからない。課題感や目的の整理、確かなアプローチまで、お気軽にご相談いた<br>
                    だけます。</div>
            </div>
        </section>
        <section class="down-direct-div">
            <img class="down-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down-direct.png" alt="">
        </section>
        <section class="wrapperInner corporationInner">
            <div id="corporateStrengths" class="corporateMiddle">
                <div class="corporateStrengthsCardBox">
                    <div class="corporateStrengthsCard card">
                        <div class="corporateStrengthsCard__Image">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/card01.png" alt="貼れる、太陽光パネル">
                        </div>
                        <div class="corporateStrengthsCard__Text">
                            <div class="img-tile">
                                <div class="smallist-circle"></div>
                                <p>貼れる！ペラペラ太陽光</p>
                            </div>
                            <p>カーポート・ビニールハウス・看板・フェンスなどニーズに合わせて自由に設置</p>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="corporateStrengthsCard__Image">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/card02.png" alt="0円太陽光">
                        </div>
                        <div class="corporateStrengthsCard__Text">
                            <div class="img-tile">
                                <div class="smallist-circle"></div>
                                <p>0円太陽光</p>
                            </div>

                            <p>毎月20万円以上の電気代をお支払いの企業さまへ</p>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="corporateStrengthsCard__Image">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/card03.png" alt="自家消費型太陽光発電">
                        </div>
                        <div class="corporateStrengthsCard__Text">
                            <div class="img-tile">
                                <div class="smallist-circle"></div>
                                <p>自家消費型太陽光発電</p>
                            </div>

                            <p>企業さまの電気代を最大5割削減し2028年からの炭素税対策にも！</p>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="corporateStrengthsCard__Image">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/card04.png" alt="ビニールハウス設置">
                        </div>
                        <div class="corporateStrengthsCard__Text">
                            <div class="img-tile">
                                <div class="smallist-circle"></div>
                                <p>ビニールハウス設置</p>
                            </div>

                            <p>農業法人さま向けペラペラ太陽光ヒートエアコンの電気代削減へ</p>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="corporateStrengthsCard__Image">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/card05.png" alt="垂直太陽光発電">
                        </div>
                        <div class="corporateStrengthsCard__Text">
                            <div class="img-tile">
                                <div class="smallist-circle"></div>
                                <p>垂直太陽光発電</p>
                            </div>
                            <p>フェンスや看板を有効活用しませんか？</p>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="corporateStrengthsCard__Image">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/card06.png" alt="キャンピングカー">
                        </div>
                        <div class="corporateStrengthsCard__Text">
                            <p>キャンピングカーやキッチンカーへのペラペラ太陽光・蓄電池の設置で電気代の経費削減へ</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tile-button-div">
                <a href="" class="tile-button">
                    <span class="tile-icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/document-icon.png" alt="資料"></span>
                    <span>資料のご請求はこちらから</span>
                    <span class="arrow">&#8250;</span>
                </a>
            </div>
        </section>
        <section id="contactArea">
            <div class="contactCard">
                <div class="contactAreaContent">
                    <span style="font-size: 50px;"><b>Contact</b></span><br>
                    <span>お問い合わせ</span>
                    <p class="contactUpperText">
                        太陽光発電・オール電化・リフォームのことならお気軽にお問い合わせください。
                    </p>
                    <div class="contactLink">
                        <a style="padding-inline: 10%;" href="" target="_blank" class="lineLink">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="LINE">
                            <span style="font-size: 14px;">LINEで無料相談</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                        <a href="" class="documentDL title-button">
                            <span class="icon"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/document-icon.png" alt="資料"></span>
                            <span style="font-size: 14px;">資料のダウンロードはこちら</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                    </div>
                    <div class="lawyerLink">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/bottomBanner.jpg" alt="弁護士費用保険「事業者のミカタ」">
                    </div>
                </div>
            </div>
            <p class="contactBottomText"><b class="slash-title">\
                </b><b class="slash-title-name">太陽光発電や蓄電池に関するトラブルでお困りの方へ</b><b class="slash-title">
                    /</b><br>私たちは専門的な相談を受け付けています。<br class="pc">近年、再生可能エネルギーの導入が進む中で、多くの住宅において太陽光発電システムが導入されていますが、<br
                    class="pc">その分、トラブルや不具合が発生するケースも増えています。例えばパネルの発電効率低下やパワコンの効率低下、<br
                    class="pc">蓄電池の劣化、設置業者とのトラブルなど、多岐にわたる問題に対応いたします。</p>
        </section>
    </main>
<?php
    get_footer(); 
?>