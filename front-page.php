<?php 
    get_header();
?>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TMXP3H53" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <header id="header">
        <div class="headerContent top-header">
            <h1 class="headerLogo">
                <a href="">
                    <span>業界15年のキャリアを通じて培った提案力</span>
                    <img class="headerLogoImage" src="<?php echo get_stylesheet_directory_uri(); ?>/images/headerLogo.png" alt="株式会社FUKURAS">
                </a>
            </h1>
            <div id="nav_content" class="headerNav">
                <ul style="font-size: 73%;">
                    <li class="linkedList"><a href="<?php echo site_url();?>">TOP</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/法人のお客様">法人のお客様</a>
                        <li class="linkedList"><a href="<?php echo site_url();?>/個人のお客様">個人のお客様</a>
                    <li class="linkedList"><a href="">強み</a>

                    </li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/会社概要">会社概要</a></li>
                    <li class="drawerList">
                        <p>事業内容</p>
                    </li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/採用情報">採用情報</a></li>
                    <li class="linkedList"><a href="<?php echo site_url();?>/問い合わせ_法人">お問い合わせ</a></li>
                </ul>
                <a href="" class="instaLink sp">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Insta_gradient.svg" alt="">
                </a>
            </div>
            <div class="headerLink top-header pc">
                <a href="" class="instaLink">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Insta_gradient.svg" alt="">
                </a>
                <a href="" target="_blank" class="headerLineLink top-header-icon pc">
                    <div class="top-header">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="">
                        <p>無料相談</p>
                    </div>
                </a>
                <a href="" class="headerDocumentLink top-header-icon pc">
                    <div class="top-header"><img class="document-icon-add"
                            src="<?php echo get_stylesheet_directory_uri(); ?>/images/document-icon-black.png">資料<br>ダウンロード</div>
                </a>
            </div>
            <button id="nav-open" class="hamburgerBtn sp">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
    <main>
        <div class="headerBanner top-img-add-group">
            <div>
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/CatchCopy.png" alt="">
            </div>
            <div>
                <img id="change-strength" src="<?php echo get_stylesheet_directory_uri(); ?>/images/strength.png" alt="">
                <div class="top-button-div">
                    <button class="top-button">個人のお客様</button>
                    <button class="top-button">法人のお客様</button>
                </div>
            </div>
        </div>
        <section class="main-mark">
            <div>
                <div class="mark-line"></div>
                <img class="mark" src="<?php echo get_stylesheet_directory_uri(); ?>/images/features.png">
            </div>
            <div class="mark-div">
                <div>
                    <p class="mark-text"><b style="color:#163469;">自然エネルギーに携わり</b>
                        <b style="color:#dbb75b;">15<b style="color:#163469;">年以上</b></b><br><b
                            style="color:#dbb75b;">豊富な経験</b><b style="color:#163469;">と</b><b
                            style="color:#dbb75b;">知識</b><b style="color:#163469;">がある</b><b
                            style="color:#dbb75b;">FUKURAS</b><b style="color:#163469;">だからできること。
                    </p>
                </div>
                <img class="house" src="<?php echo get_stylesheet_directory_uri(); ?>/images/house.png" alt="">
            </div>
        </section>
        <section class="blog">
            <div class="content-blog">
                <img style="width: 60px;" class="img-person" src="<?php echo get_stylesheet_directory_uri(); ?>/images/person.png" alt="">
                <div class="blog-line"></div>
                <div class="blog-text">
                    <p><b>お客様に合わせたカスタムコンサルティング</b></p>
                    <p style="font-size: 13px;">個人・法人問わずご提案いたします。</p>
                </div>
            </div>
            <div class="content-blog">
                <img class="img-person img-com-hand" style="width: 60px;" src="<?php echo get_stylesheet_directory_uri(); ?>/images/computer.png" alt="">
                <div class="blog-line"></div>
                <div class="blog-text">
                    <p><b>申請手続きのサポート</b></p>
                    <p style="font-size: 13px;">地方自治体の補助金申請、国の申請手続きなどに精通しているため安心してご相談いただけます。</p>
                </div>
            </div>
            <div class="content-blog">
                <img style="width: 60px;" class="img-person img-com-hand" src="<?php echo get_stylesheet_directory_uri(); ?>/images/hand.png" alt="">
                <div class="blog-line"></div>
                <div class="blog-text">
                    <p><b>購入後のサポートが充実</b></p>
                    <p style="font-size: 13px;">販売して終わりではなく購入後もお客様へ寄り添い続けます</p>
                </div>
            </div>
            <div class="img-blog">
                <img class="img-content-1" src="<?php echo get_stylesheet_directory_uri(); ?>/images/content-1.png" alt="">
                <img class="img-content-2" src="<?php echo get_stylesheet_directory_uri(); ?>/images/content-2.png" alt="">
            </div>
        </section>
        <div class="right-circle">
            <img class="right-circle-mark" src="<?php echo get_stylesheet_directory_uri(); ?>/images/our-strength.png">
        </div>
        <section>
            <div class="right-circle-card">
                <div class="right-circle-blog">
                    <p style="font-size: 14px;">売り込み・しつこい営業は行いません。お客様に合わせた最適なプランをご提案します。</p>
                    <img style="width: 200px;margin-top: 5px;" src="<?php echo get_stylesheet_directory_uri(); ?>/images/personAB.png" alt="">
                    <button class="right-circle-button">個人のお客様へ　〉</button>
                </div>
                <div class="right-circle-blog">
                    <p style="font-size: 14px;">気軽に相談できる自然エネルギー事業のパートナー</p>
                    <img style="width: 160px;margin-top: 5px;" src="<?php echo get_stylesheet_directory_uri(); ?>/images/persons.png" alt="">
                    <button class="right-circle-button"
                        style="background-color: #fff;color: #dbb75b;border: solid 2px #dbb75b;">法人のお客様へ　〉</button>
                </div>
            </div>
            <div class="shadow-content">
                <div class="shadow-div">
                    <div class="shadow">
                        <div class="parallelogram-shadow-text">事業</div>
                        <p style="font-size: 30px;color: #163469;">を</p>
                        <p style="font-size: 35px; color: #dbb75b;">FUKURAS</p>
                    </div>
                    <div class="shadow">
                        <div class="parallelogram-shadow-text">雇用</div>
                        <p style="font-size: 30px;color: #163469;">を</p>
                        <p style="font-size: 35px; color: #dbb75b;">FUKURAS</p>
                    </div>
                    <div class="shadow">
                        <div class="parallelogram-shadow-text">笑顔</div>
                        <p style="font-size: 30px;color: #163469;">を</p>
                        <p style="font-size: 35px; color: #dbb75b;">FUKURAS</p>
                    </div>
                </div>
                <div class="direct-line-div">
                    <button style="color: #fff;" class="right-circle-button">会社概要はこちら　〉</button>
                    <img class="direct-line" src="<?php echo get_stylesheet_directory_uri(); ?>/images/direct-line.png" alt="">
                </div>
            </div>
        </section>
        <section>
            <div class="small-tile">
                <p style="font-size: 15px;">ブログでは、最新情報をお届けしています。</p>
                <div class="tile">
                    <div class="bin-tile-div">
                        <div class="bin-big-tile"></div>
                        <button class="bin-tile-button">お知らせ</button>
                        <p>タイトル</p>
                        <p style="color: #c3c3c3;">2025.07.01</p>
                    </div>
                    <div class="bin-tile-div">
                        <div class="bin-big-tile"></div>
                        <button class="bin-tile-button">お知らせ</button>
                        <p>タイトル</p>
                        <p style="color: #c3c3c3;">2025.07.01</p>
                    </div>
                    <div class="bin-tile-div">
                        <div class="bin-big-tile"></div>
                        <button class="bin-tile-button">お知らせ</button>
                        <p>タイトル</p>
                        <p style="color: #c3c3c3;">2025.07.01</p>
                    </div>
                    <div id="end-big-tile" class="bin-tile-div">
                        <div class="bin-big-tile"></div>
                        <button class="bin-tile-button">お知らせ</button>
                        <p>タイトル</p>
                        <p style="color: #c3c3c3;">2025.07.01</p>
                    </div>
                </div>
                <button class="right-circle-button white-button" style="margin-block: 30px;">もっとみる　〉</button>
            </div>
            <div class="small-tile">
                <p style="font-size: 15px;">弊社Instagramもぜひフォローください。</p>
                <div class="tile">
                    <div class="bin-tile-div">
                        <div class="bin-tile"></div>
                    </div>
                    <div class="bin-tile-div">
                        <div class="bin-tile"></div>
                    </div>
                    <div class="bin-tile-div">
                        <div class="bin-tile"></div>
                    </div>
                    <div id="end-small-tile" class="bin-tile-div">
                        <div class="bin-tile"></div>
                    </div>
                </div>
                <button class="right-circle-button white-button" style="margin-block: 30px;">もっとみる　〉</button>
            </div>
            <div class="direct-line-div">
                <button style="color: #fff;" class="right-circle-button">会社概要はこちら　〉</button>
                <img class="direct-line" src="<?php echo get_stylesheet_directory_uri(); ?>/images/direct-line.png" alt="">
            </div>
        </section>
        <section class="earth-div">
            <div class="earth-left">
                <img class="earth " src="<?php echo get_stylesheet_directory_uri(); ?>/images/earth.png" alt="">
                <div class="recruit-title">
                    <p style="color: #fff; font-size: 60px;">Recruit</p>
                    <p style="color: #fff;">採用情報</p>
                </div>
            </div>
            <div class="earth-right">
                <div class="earth-title">
                    <div style="color: #fff; font-size: 55px;">Recruit<br>
                        <p style="font-size: 20px;">採用情報</p>
                    </div>
                </div>
                <div class="shadow-text" style=" color: #163469;">
                    <div class="shadow-1">
                        <p class="recruit-small-txt">FUKURASは</p>
                        <div class="recruit-big-txt parallelogram-shadow-text">SDGs</div>
                        <p class="recruit-small-txt">　や　</p>
                        <div class="recruit-big-txt parallelogram-shadow-text">環境ビジネス</div>
                        <p class="recruit-small-txt">　へ　</p>
                    </div>
                    <div class="shadow-1">
                        <div class="recruit-big-txt parallelogram-shadow-text">共に取り組む人材</div>
                        <p class="recruit-small-txt">　を募集しています</p>
                    </div>
                    <div class="earth-right-button-div">
                        <button class="right-circle-button earth-right-button" style="color: #fff;">詳しくはこちら　〉</button>
                    </div>
                </div>
            </div>
        </section>
        <section class="earth-div-sp">
            <div class="earth-left earth-left-sp">
                <img class="earth_sp " src="<?php echo get_stylesheet_directory_uri(); ?>/images/earth.png" alt=""> 
                <div class="earth-title-sp">
                    <div style="color: #fff; font-size: 35px;">Recruit<br>
                        <p style="font-size: 15px;">採用情報</p>
                    </div>
                </div>
            </div>
            <div class="earth-right-sp">
                <div class="shadow-text" style=" color: #163469;">
                    <div class="shadow-1">
                        <p class="recruit-small-txt">FUKURASは</p>
                        <div class="recruit-big-txt-sp parallelogram-shadow-text">SDGs</div>
                        <p class="recruit-small-txt">や</p>
                        <div class="recruit-big-txt-sp parallelogram-shadow-text">環境ビジネス</div>
                        <p class="recruit-small-txt">へ</p>
                    </div>
                    <div class="shadow-1">
                        <div class="recruit-big-txt-sp parallelogram-shadow-text">共に取り組む人材</div>
                        <p class="recruit-small-txt">を募集しています</p>
                    </div>
                    <div class="earth-right-button-div">
                        <button class="right-circle-button earth-right-button" style="color: #fff;">詳しくはこちら　〉</button>
                    </div>
                </div>
            </div>
        </section>
        <section id="contactArea">
            <div class="contactCard">
                <div class="contactAreaContent">
                    <span style="font-size: 50px; color: #000;"><b>Contact</b></span><br>
                    <span style="color: #000;">お問い合わせ</span>
                    <p class="contactUpperText">
                        太陽光発電・オール電化・リフォームのことならお気軽にお問い合わせください。
                    </p>
                    <div class="contactLink">
                        <a style="padding-inline: 10%;" href="" target="_blank" class="lineLink">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="LINE">
                            <span style="font-size: 14px;">LINEで無料相談</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                        <a href="" class="documentDL">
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
            <p class="contactBottomText"><b style="font-size: 20px;"><b style="color: blue; font-size: 30px;">\
                    </b><b style="color: #000;">太陽光発電や蓄電池に関するトラブルでお困りの方へ</b><b style="color: blue; font-size: 30px;">
                        /</b></b><br>
            <p class="contactBottomText contactBottomTextdown">
                私たちは専門的な相談を受け付けています。近年、再生可能エネルギーの導入が進む中で、多くの住宅において太陽光発電システムが導入されていますが、その分、トラブルや不具合が発生するケースも増えています。例えばパネルの発電効率低下やパワコンの効率低下、蓄電池の劣化、設置業者とのトラブルなど、多岐にわたる問題に対応いたします。
            </p>
            </p>
        </section>
        <div class="sp__footerLinkBox sp jump_set-inner">
            <a href="" class="headerLineLink">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="">
                <p>無料相談</p>
            </a>
            <a href="" class="headerDocumentLink">資料<br>ダウンロード</a>
        </div>
    </main>
<?php
    get_footer(); 
?>