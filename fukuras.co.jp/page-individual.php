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
                        <p>個人のお客様</p>
                    </div>
                    <div class="small-div"></div>
                </div>
                <img class="bana-mark-img" src="<?php echo get_stylesheet_directory_uri(); ?>/images/sunlight.png" alt="">
            </div>
            <div class="direct-points-div-PC">
                <img class="direct-points" src="<?php echo get_stylesheet_directory_uri(); ?>/images/direct-points.png" alt="">
                <div>
                    <div class="shadow" style="margin-bottom: -20px;">
                        <p style="font-size: 200%; ">太陽光と共に暮らす毎日</p>
                        <p style="font-size: 25px;">を</p>
                        <div class="parallelogram-shadow-text">トータルサポート</div>
                    </div>
                    <div>
                        <div class="direct-text-div">
                            <div class="direct-points-text">
                                <p class="direct-points-small-txt">太陽光パネルに興味はあるけど売り込まれることが</p>
                                <p class="direct-points-big-txt">心配</p>
                                <p class="direct-points-small-txt">で問い合わせができない方</p>
                            </div>
                            <div class="direct-points-text">
                                <p class="direct-points-small-txt">ご自宅・生活スタイルにあった</p>
                                <p class="direct-points-big-txt">方法</p>
                                <p class="direct-points-small-txt">を知りたい方など、お気軽にご相談お問い合わせください。</p>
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
        <section class="question-div">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/question.png" alt="">
        </section>
        <section class="our_strength_div">
            <img class="our_strength" src="<?php echo get_stylesheet_directory_uri(); ?>/images/our strenths.png" alt="">
            <div class="person-group">
                <div class="our_strength_right">
                    <div class="our_strength_txt">
                        <div class="slash-mark">
                            <p class="slash-character-size">ご安心ください！</p>
                            <div class="slash-mark-main">
                                <div class="slash-size">\</div>
                                <p class="slash-character">売り込み・しつこい営業は<br>
                                    一切行いません</p>
                                <p class="slash-size">/</p>
                            </div>
                        </div>
                        <img class="raised-person-img" src="<?php echo get_stylesheet_directory_uri(); ?>/images/raised-person.png" alt="">
                    </div>
                    <div class="our_strength_right_small_txt">当社は、太陽光業界に精通し専門的な<br>
                        立場から、あなたにベストなご提案が<br>
                        可能です。どんな些細なことでも、お<br>
                        気軽にご相談ください。<br>
                    </div>
                </div>
                <div class="our_strength_right">
                    <div class="our_strength_txt">
                        <div class="slash-mark">
                            <p class="slash-character-size">お任せください！</p>
                            <div class="slash-mark-main">
                                <div class="slash-size">\</div>
                                <p class="slash-character">ご自宅・生活スタイルにあった<br>
                                    プランをご提案します</p>
                                <p class="slash-size">/</p>
                            </div>
                        </div>
                        <img class="raised-person-img" src="<?php echo get_stylesheet_directory_uri(); ?>/images/tak-man.png" alt="">
                    </div>
                    <div class="our_strength_right_small_txt">営業ノルマのある他社とは圧倒的に違<br>
                        い、お客様のご状況・ご希望にあった<br>
                        最適なプランをご提案することができ<br>
                        ます。<br>
                    </div>
                </div>
            </div>
        </section>
        <img class="our_strength products-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/products.png" alt="">
        <section class="wrapperInner corporationInner products">
            <div id="corporateStrengths" class="corporateMiddle">
                <div class="corporateStrengthsCardBox">
                    <div class="corporateStrengthsCard ">
                        <div class="">
                            <img class="untitled-tile" src="<?php echo get_stylesheet_directory_uri(); ?>/images/Untitled-1.png" alt="貼れる、太陽光パネル">
                        </div>
                        <button class="produnt-button">太陽光発電</button>
                        <div class="corporateStrengthsCard__Text products-text ">
                            <p>ご自宅・生活スタイルにあ
                                った太陽光の発電プランを
                                ご提案します。</p>
                        </div>
                        <img class="down-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down.png" alt="">
                        <div class="product-down">
                            <div class="parallelogram-shadow-text product-slash">こんな方におすすめ</div>
                            <div class="product-down-text-div">
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">住宅の建設を検討中の方</p>
                                </div>
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">自然エネルギーや太陽光発電に興味のある方</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard ">
                        <div class="">
                            <img class="untitled-tile" src="<?php echo get_stylesheet_directory_uri(); ?>/images/Untitled-2.png" alt="0円太陽光">
                        </div>
                        <button class="produnt-button">V2Hシステム</button>
                        <div class="corporateStrengthsCard__Text products-text ">
                            <p>電気自動車のバッテリーを
                                住宅の電力として活用する
                                システムです。</p>
                        </div>
                        <img class="down-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down.png" alt="">
                        <div class="product-down">
                            <div class="parallelogram-shadow-text product-slash">こんな方におすすめ</div>
                            <div class="product-down-text-div">
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">電気自動車を購入予定、または購入された方</p>
                                </div>
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">電気自動車をご利用中の方</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="">
                            <img class="untitled-tile" src="<?php echo get_stylesheet_directory_uri(); ?>/images/Untitled-3.png" alt="自家消費型太陽光発電">
                        </div>
                        <button class="produnt-button">蓄電池</button>
                        <div class="corporateStrengthsCard__Text products-text ">
                            <p>太陽光発電と連携し、日中
                                溜めた電力を蓄えて、夜間
                                や非常時に活用できます。</p>
                        </div>
                        <img class="down-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down.png" alt="">
                        <div class="product-down">
                            <div class="parallelogram-shadow-text product-slash">こんな方におすすめ</div>
                            <div class="product-down-text-div">
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">住宅の建設を検討中の方</p>
                                </div>
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">非常時への備えを検討中の方</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="">
                            <img class="untitled-tile" src="<?php echo get_stylesheet_directory_uri(); ?>/images/Untitled-4.png" alt="ビニールハウス設置">
                        </div>
                        <button class="produnt-button">IHクッキングヒーター</button>
                        <div class="corporateStrengthsCard__Text products-text ">
                            <p>火災のリスクをおさえるこ
                                とができます。お手入れも
                                簡単です。</p>
                        </div>
                        <img class="down-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down.png" alt="">
                        <div class="product-down">
                            <div class="parallelogram-shadow-text product-slash">こんな方におすすめ</div>
                            <div class="product-down-text-div">
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">住宅の建設を検討中の方</p>
                                </div>
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">ガスコンロからの切り替えをご検討中の方</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="">
                            <img class="untitled-tile" src="<?php echo get_stylesheet_directory_uri(); ?>/images/Untitled-5.png" alt="垂直太陽光発電">
                        </div>
                        <button class="produnt-button">エコキュート</button>
                        <div class="corporateStrengthsCard__Text products-text ">
                            <p style="margin-bottom: 23px;">空気の熱を利用しお湯を沸
                                かす家庭用給湯システム。</p>
                        </div>
                        <img class="down-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down.png" alt="">
                        <div class="product-down">
                            <div class="parallelogram-shadow-text product-slash">こんな方におすすめ</div>
                            <div class="product-down-text-div">
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">電気温水器を使用中の方</p>
                                </div>
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">電気代を節約したい方</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="corporateStrengthsCard">
                        <div class="">
                            <img class="untitled-tile" src="<?php echo get_stylesheet_directory_uri(); ?>/images/Untitled-6.png" alt="キャンピングカー">
                        </div>
                        <button class="produnt-button">ペラペラ太陽光</button>
                        <div class="corporateStrengthsCard__Text products-text ">
                            <p>薄さ3ミリの太陽光パネル
                                あらゆる場所に設置するこ
                                とができます。</p>
                        </div>
                        <img class="down-circle" src="<?php echo get_stylesheet_directory_uri(); ?>/images/down.png" alt="">
                        <div class="product-down">
                            <div class="parallelogram-shadow-text product-slash">こんな方におすすめ</div>
                            <div class="product-down-text-div">
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">設置する環境に左右されて</p>
                                </div>
                                <div class="product-down-text">
                                    <div class="smallist-circle"></div>
                                    <p style="font-size: 80%;">太陽光パネルの設置ができない方</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tile-button-div">
                <a href="<?php echo get_stylesheet_directory_uri(); ?>/" class="tile-button">
                    <span>資料のご請求はこちらから</span>
                    <span class="arrow">&#8250;</span>
                </a>
            </div>
        </section>
        <section>
            <div class="contactCard">
                <div class="contactAreaContent">
                    <span style="font-size: 50px;"><b>Contact</b></span><br>
                    <span>お問い合わせ</span>
                    <p class="contactUpperText">
                        太陽光発電・オール電化・リフォームのことならお気軽にお問い合わせください。
                    </p>
                    <div class="contactLink">
                        <a style="padding-inline: 10%;" href="<?php echo get_stylesheet_directory_uri(); ?>/" target="_blank" class="lineLink">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/LINE.png" alt="LINE">
                            <span style="font-size: 14px;">LINEで無料相談</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                        <a href="<?php echo get_stylesheet_directory_uri(); ?>/" class="documentDL title-button">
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