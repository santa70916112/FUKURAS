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

    <main class="sign-main">
        <div class="bana bana-back">
            <div class="circle-left">
                <div class="small-circle-left small-circle-margin">
                    <div class="small-circle"></div>
                    <p>お問い合わせ</p>
                </div>
                <div class="small-div"></div>
            </div>
        </div>
        <section>
            <div class="wrapperInner contact__wrapper">
                <div class="sign-title">
                    <p>法人／個人を選択後、下記お問い合わせフォームをご入力ください。（</p>
                    <p style="color: red;">※</p>
                    <p>は必須項目です）</p>
                </div>
                <div class="form-toggle">
                    <!-- 個人向けのラジオボタンをデフォルトで選択 -->
                    <label class="form-toggle-btn btnCorporate sign-button">
                        <input type="radio" name="formType" value="corporate" checked=""> 法人のお客様
                    </label>
                    <label class="form-toggle-btn btnIndividual sign-button">
                        <input type="radio" name="formType" value="individual"> 個人のお客様
                    </label>
                </div>


                <!-- 法人向けフォーム -->
                <div id="corporateForm" class="contact-form form-visible">
                    <div class="wpcf7 no-js" id="wpcf7-f38-o1" lang="ja" dir="ltr" data-wpcf7-id="38">
                        <div class="screen-reader-response">
                            <p role="status" aria-live="polite" aria-atomic="true"></p>
                            <ul></ul>
                        </div>
                        <form action="/contact/#wpcf7-f38-o1" method="post"
                            class="wpcf7-form init wpcf7-acceptance-as-validation" aria-label="コンタクトフォーム"
                            novalidate="novalidate" data-status="init">
                            <div style="display: none;">
                                <input type="hidden" name="_wpcf7" value="38">
                                <input type="hidden" name="_wpcf7_version" value="6.0.6">
                                <input type="hidden" name="_wpcf7_locale" value="ja">
                                <input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f38-o1">
                                <input type="hidden" name="_wpcf7_container_post" value="0">
                                <input type="hidden" name="_wpcf7_posted_data_hash" value="">
                            </div>
                            <div>
                                <label class="label sign-label labelCompanyName">会社名<p style="color: red;">※</p>
                                </label>
                                <input class="sign-input" type="text">
                            </div>
                            <div>
                                <label class="label sign-label labelCompanyName">メールアドレス<p style="color: red;">※</p>
                                </label>
                                <input class="sign-input" type="text">
                            </div>
                            <div>
                                <label class="label sign-label labelCompanyName">電話番号<p style="color: red;">※</p>
                                </label>
                                <input class="sign-input" type="text">
                            </div>
                            <label class="label sign-label labelMessage">お問い合わせ内容<p style="color: red;">※</p>
                            </label>
                            <textarea class="textarea" name="" id=""></textarea>
                            <div class="sign-check">
                                <p>当社を知ったきっかけをご記入ください</p>
                                <p style="color: red;">※</p>
                            </div>
                            <div class="check-group">
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">ホームページ</label>
                                </div>
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">口コミ</label>
                                </div>
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">紹介</label>
                                </div>
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">検索サイト</label>
                                </div>
                            </div>
                            <div class="input-check">
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">その他</label>
                                </div>
                                <input class="check-input sign-input" type="text">
                            </div>
                            <div class="check-input-txt ">より詳しい資料をご希望される場合はチェックをお願いいたします。</div>
                            <div class="documentCheck check marginTop" style="margin-left: 40px;">
                                <input type="checkbox" id="myCheck">
                                <label for="myCheck">詳しい資料を希望する</label>
                            </div>
                            <label class="label sign-label labelCompanyName ">折り返しのご連絡<p
                                    style="color: red;">※</p></label>
                            <div class="check-group marginGroup">
                                <div class="documentCheck check ">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">OK</label>
                                </div>
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">NG</label>
                                </div>
                            </div>
                            <label class="label sign-label labelCompanyName ">ご希望のご連絡方法<p
                                    style="color: red;">※</p></label>
                            <div class="check-group marginGroup">
                                <div class="documentCheck check ">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">電話</label>
                                </div>
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">メール</label>
                                </div>
                                <div class="documentCheck check">
                                    <input type="checkbox" id="myCheck">
                                    <label for="myCheck">どちらでも</label>
                                </div>
                            </div>
                            <div class="submit-div">
                                <div class="documentCheck check submit-label">
                                    <input type="checkbox" id="myCheck">
                                    <label class="label sign-label labelCompanyName ">プライバシーポリシーを読み、理解しました。<p
                                            style="color: red;">※
                                        </p></label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div id="submitBoxIndividual" class="submitBox">
                        <input class="wpcf7-form-control wpcf7-submit has-spinner submit-button" type="submit"
                            value="送信">
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php
    get_footer(); 
?>