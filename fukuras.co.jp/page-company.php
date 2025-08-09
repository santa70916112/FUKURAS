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
        <section class="">
            <div class="bana">
                <div class="circle-left">
                    <div class="small-circle-left">
                        <div class="small-circle"></div>
                        <p>会社概要</p>
                    </div>
                    <div class="small-div"></div>
                </div>
                <img class="bana-mark-img bana-mark-size" src="<?php echo get_stylesheet_directory_uri(); ?>/images/solar.png" alt="">
            </div>
        </section>
        <section class="company-history">
            <!-- <div class="circle"></div> -->
            <!-- <div class="circle"></div> -->
            <h2 class="center">
                <div class="mark-hidden">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/mark-hidden.png" alt="solar-mark" style="width: 30px;">
                    <span>FUKURAS</span>
                </div>
                <div>
                    <span style="font-size: 250%; color: #163469;"><b>\</b></span>
                    <span class="parallelogram-shadow-title">社名の由来と創業ストーリー</span>
                    <span style="font-size: 250%; color: #163469;"><b>/</b></span>
                </div>
            </h2>
            <div class="right-circle-div">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/right-circle.png" alt="">
            </div>
            <div class="company-origin">
                <p>FUKURASという社名には、「福をふくらす」 「幸福に暮らす」という願いが込められています。 きっと、誰もが一度は感じたことがあると思います。
                    どれだけ誠実に働いても、挑戦しても、その努力が正当に評価されない瞬間があることを。報われない努力。届かない声。壊れていく組織。</p>
                <p>
                    「こんなはずじゃなかった」<br>
                    ――――そう思いながらも、前に進むしかない。</p>
                <p>
                    私も、そんな現実の中にいました。だから、覚悟を決めました。同じような思いを、もう誰にもさせたくない。
                    努力が報われる場所を、今度は自分の手でつくろうと。ここで働く人が、自分の挑戦に誇りを持ち、胸を張って「ここで働いている」と言える。
                    そんなチームを、仲間と一緒に育てていきます。
                    再生可能エネルギーというフィールドから、社会と働き方の未来を照らしていく。それが私たちFUKURASの使命です。
                </p>
            </div>
            <div class="company-story">
                <div class="story-content">
                    <div>
                        <h3><b>MISSION</b></h3>
                        <span><b>使命</b></span>
                    </div>
                    <div></div>
                    <div>
                        <p>
                            <b>幸福に暮らす日常を、当たり前に。</b>
                        </p>
                        <p>
                            私たちは、太陽の力と挑戦の心で、明日を照らし続けます。
                        </p>
                    </div>
                </div>
                <div class="story-content">
                    <div>
                        <h3><b>VISION</b></h3>
                        <span><b>未来像</b></span>
                    </div>
                    <div></div>
                    <div>
                        <p>
                            <b>お客様には、正しい選択を。社会には、正しい価値を。</b>
                        </p>
                        <p>
                            FUKURASは、前向きな知識と経験で、価値ある選択肢を広め、<br>
                            幸福が当たり前になる未来を秋田から照らします。
                        </p>
                    </div>
                </div>
                <div class="story-content">
                    <div>
                        <h3><b>VALUE</b></h3>
                        <span><b>行動指針</b></span>
                    </div>
                    <div></div>
                    <div>
                        <p>
                            <b>幸福に暮らす日常を、当たり前に。</b>
                        </p>
                        <p>
                            私たちは、太陽の力と挑戦の心で、明日を照らし続けます。
                        </p>
                    </div>
                </div>
            </div>
            <div class="left-circle-div">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/left-circle.png" alt="">
            </div>
        </section>
        <div class="company-circle">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/company.png" alt="">
        </div>
        <section>
            <div class="wrapperInner companyTopInner">
                <address>
                    <ul>
                        <li>
                            <dl>
                                <dt>商号</dt>
                                <dd>株式会社FUKURAS</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>所在地</dt>
                                <dd>本社<br>
                                    〒010-0914 秋田県秋田市保戸野千代田町16-20<br>
                                    電話 018-808-9512　FAX 018-803-4506</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>代表取締役</dt>
                                <dd>熊谷 裕太</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>事業内容</dt>
                                <dd>◼️【太陽光発電システム・蓄電池システム・V2Hシステム・オール電化の提案・販売・施工・管理】<br>
                                    ◼️【中小企業のための初期費用０円・自家消費型太陽光】<br>
                                    ◼️【新電力切替のご提案】<br>
                                    ◼️【ペラペラ太陽光パネルの卸販売】</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>取扱商品</dt>
                                <dd>太陽光発電・蓄電池・エコキュート・IHクッキングヒーター・V2Hシステム</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>取引先</dt>
                                <dd>三菱住環境システムズ株式会社・ハンファQセルズジャパン株式会社・ニチコン株式会社・長州産業株式会社・シャープ株式会社・カナディアン・ソーラー・ジャパン株式会社・ソーラーフロンティア株式会社・株式会社エクソル・株式会社ティーエスピー・京セラ株式会社・パナソニック株式会社・ダイキン工業株式会社・オムロン株式会社・住友電気工業株式会社・M-IBC株式会社
                                </dd>
                            </dl>
                        </li>
                    </ul>
                </address>
                <div class="companyRS">
                    <div class="companyRSCard">
                        <p>グリーン電力証明書を発行しています</p>
                        <div class="companyRSCardImage">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/terte.png" alt="グリーン電力証書">
                        </div>
                    </div>
                    <div class="companyRSCard">
                        <p>秋田県で脱炭素の取り組みをしています</p>
                        <div class="companyRSCardImage">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/fukuras.png" alt="あきたゼロカーボンアクション宣言書">
                        </div>
                    </div>
                    <div class="companyRSCard">
                        <p>秋田県SDGsパートナーに登録しています</p>
                        <div class="companyRSCardImage">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/akita.png" alt="秋田県SDGsパートナー登録証">
                        </div>
                    </div>
                </div>
                <div class="companySDGsCard">
                    <div class="companySDGsCardImage">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/goal.png" alt="">
                    </div>
                    <div class="companySDGsCardText">
                        <h4>SDGsの取り組み</h4>
                        <p>持続可能な開発目標（SDGs）とは、2001年に策定されたミレニアム開発目標（MDGs）の継続として2015年9月の国連サミットで採択された「持続可能な開発のための2030アジェンダ」にて記載された2030年までに持続可能でよりよい世界を目指す国際目標です
                            <br>持続可能な世界を実現するための17のゴール・169のターゲットから構成され、地球上の「誰一人として取り残さない（leave no one
                            behind）」ことを誓っています。SDGsは発展途上国のみならず、先進国自身が取り組むユニバーサル（普遍的）なものであり、日本としても積極的に取り組んでいます。（※外務省ウェブサイトより）
                        </p>
                    </div>
                </div>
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