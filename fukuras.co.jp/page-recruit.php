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
                        <p>採用情報</p>
                    </div>
                    <div class="small-div"></div>
                </div>
                <img class="bana-mark-img bana-mark-size" src="<?php echo get_stylesheet_directory_uri(); ?>/images/worker.png" alt="">
            </div>
        </section>
        <section class="company-history">
            <div class="direct-points-div">
                <img class="direct-points" src="<?php echo get_stylesheet_directory_uri(); ?>/images/direct-points.png" alt="">
                <div style="width: 100%;">
                    <div class="shadow">
                        <p class="direct-points-div-font">あなたの</p>
                        <div class="parallelogram-shadow-tex-font parallelogram-shadow-text ">「やってきたこと」が、</div>
                    </div>
                    <div class="shadow fukuras-para">
                        <p class="direct-points-div-font">FUKURASでは</p>
                        <div class="parallelogram-shadow-tex-font parallelogram-shadow-text">武器</div>
                        <p class="direct-points-div-font">になります。</p>
                    </div>
                </div>
            </div>
            <div class="title-down">「努力には価値がある」「誠実に向き合えば、結果はついてくる」</div>
            <div class="right-circle-div">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/right-circle.png" alt="">
            </div>
            <div class="img-text">
                <div class="company-origin job-origin">
                    <p>これは、私たちFUKURASが大切にしている価値観です。</p>
                    <p>FUKURASは、再生可能エネルギーを通じて<br>人と地域の「未来を守る選択肢」を届けるスタートアップです。<br>会社はまだ若く、仕組みもこれから。</p>
                    <p>これは、私たちFUKURASが大切にしている価値観です。<br> 長年、頑張ってきたのに評価されなかった。<br> 拘束時間ばかり長く、収入 </p>
                    <p>だからこそ、あなたの理想・経験・夢を、まっすぐ反映できる環境があります。<br>今までの「くやしさ」も「想い」も、全部持ってきてください。<br>一緒に、人生を変える仕事を始めましょう。</p>
                </div>
                <img class="image-1" src="<?php echo get_stylesheet_directory_uri(); ?>/images/img-1.png" alt="">
                <img class="image-2" src="<?php echo get_stylesheet_directory_uri(); ?>/images/img-2.png" alt="">
            </div>
            <div class="left-circle-div">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/left-circle.png" alt="">
            </div>
        </section>
        <section>
            <div class="job-image">
                <div class="job-circle">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/job-discription.png" alt="">
                </div>
                <img class="mark-sun" src="<?php echo get_stylesheet_directory_uri(); ?>/images/mark-hidden.png" alt="">
            </div>
            <div class="wrapperInner companyTopInner"
                style="margin-top: 30%; background-color: #fff;width: 80%; border-radius: 20px;">
                <address>
                    <ul>
                        <li>
                            <dl>
                                <dt>仕事内容</dt>
                                <dd>・太陽光発電パネル・蓄電池などの提案、販売（戸建住宅が対象）<br>
                                    ・初回訪問での即販売はしません。<br>
                                    ・まずはご提案を聞いてくださる方を見つけ、信頼関係を築く仕事です。</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>勤務地</dt>
                                <dd>業務委託（正社員登用制度あり）</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>代表取締役</dt>
                                <dd>秋田県全域（中心：秋田市）</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>勤務時間</dt>
                                <dd>要相談</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>休日・休暇</dt>
                                <dd>自由（あなたのペースで）</dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>報酬</dt>
                                <dd>報酬月額30万円〜（完全成果報酬）＋商談手当5,000円-IBC株式会社
                                </dd>
                            </dl>
                        </li>
                        <li>
                            <dl>
                                <dt>備考</dt>
                                <dd>トークマニュアル、稼ぎ方、ロープレ、基本ルールあり
                                </dd>
                            </dl>
                        </li>
                    </ul>
                    <div class="job-down">
                        <div class="job-down-unit">
                            <div class="slash-mark-main" style="color: #163469;">
                                <div class="slash-size">\</div>
                                <p class="slash-character">こんな方を歓迎しています</p>
                                <p class="slash-size">/</p>
                            </div>
                            <div class="right-text-group">
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">未経験者大歓迎（しっかりサポートします）
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">フットワーク軽く動ける方
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">太陽光販売・教材・出版・配達などの営業経験者
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">個人事業主として挑戦したい方
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">ミドル世代の方、大歓迎です！
                                </div>


                            </div>
                        </div>
                        <div class="job-down-unit">
                            <div class="slash-mark-main" style="color: #163469;">
                                <div class="slash-size">\</div>
                                <p class="slash-character">FUKURASのアピールポイント</p>
                                <p class="slash-size">/</p>
                            </div>
                            <div class="right-text-group">
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">初訪問で無理な販売は一切なし
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">ノルマなし。売上が給与にきちんと反映されます
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">稼げるまで徹底サポート
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">営業経験者が感じる“理不尽”がない職場
                                </div>
                                <div class="right-text">
                                    <img class="right-direct" src="<?php echo get_stylesheet_directory_uri(); ?>/images/right.png" alt="">会社の仕組みづくりから一緒に携われるチャンスあり！
                                </div>

                            </div>
                        </div>
                    </div>

                </address>
            </div>
        </section>
        <section class="footer-top">
            <div class="footer-top-title">
                <div class="small-circle"></div>
                <div>最後に、あなたへ。</div>
            </div>
            <div class="foooter-top-content">
                <div class="foooter-top-content-1">
                    <p>売上と給与のバランスが見合わない…</p>
                    <p>成果が反映されない…</p>
                    <p>拘束時間が長すぎる…</p>
                </div>
                <div class="foooter-top-content-2">もし、そんな経験があるなら、FUKURASは真逆の会社です。<br>
                    あなたの努力と誠実さが、まっすぐ結果につながる。そんな営業の“本来のやりがい”を、<br>
                    ここで取り戻してほしいと思っています。まだまだ成長途中の会社だからこそ、あなたの<br>
                    力が必要です。FUKURASというフィールドで、自分らしく、自由に、走ってみませんか？</div>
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
                            <img src="images/LINE.png" alt="LINE">
                            <span style="font-size: 14px;">LINEで無料相談</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                        <a href="" class="documentDL title-button">
                            <span class="icon"><img src="images/document-icon.png" alt="資料"></span>
                            <span style="font-size: 14px;">資料のダウンロードはこちら</span>
                            <span class="arrow">&#8250;</span>
                        </a>
                    </div>
                    <div class="lawyerLink">
                        <img src="images/bottomBanner.jpg" alt="弁護士費用保険「事業者のミカタ」">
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