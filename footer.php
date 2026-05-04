<footer>
    <section class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-4 text-center">
					<?php echo tb457_requisites(); ?>
                    <div class="copyright"><a href="https://pingwin.by/" target="_blank">Продвижение сайта -
                            PingWin.by</a></div>
                </div>
                <div class="col-md-4 col-sm-4 text-center">
                    <h4>Социальные сети</h4>
					<?php echo tb457_socials(); ?>
                </div>
                <div class="col-md-4 col-sm-4 text-center">
                    <h4>Контактная информация</h4>
					<?php echo tb457_address(); ?>
                    <div class="d-flex flex-column">
						<?php echo tb457_phones( with_icon: false ); ?>
                    </div>
					<?php echo tb457_email(); ?>
                </div>
                <p style="font-size:10px;text-align: center;" class="mt-3 mb-3">Данный интернет-сайт, а также вся
                    информация
                    о товарах и
                    ценах, предоставленная на нём, носит исключительно информационный характер и ни при каких
                    условиях
                    не является публичной офертой</p>
            </div>
        </div>
    </section>
</footer>

<?php get_template_part( 'template-parts/call-modal' ); ?>
<?php get_template_part( 'template-parts/order-modal' ); ?>

<?php wp_footer(); ?>

<script src="//code-ya.jivosite.com/widget/auRhfufRQ7" async></script>
<!-- BEGIN JIVOSITE CODE {literal} -->
<!--suppress JSUnresolvedReference -->
<script type='text/javascript'>
    (function () {
        const widget_id = 'LB9eXirPxp';
        const d = document;
        const w = window;

        function l() {
            const s = document.createElement('script');
            s.type = 'text/javascript';
            s.async = true;
            s.src = '//code.jivosite.com/script/widget/' + widget_id;
            const ss = document.getElementsByTagName('script')[0];
            ss.parentNode.insertBefore(s, ss);
        }

        if (d.readyState === 'complete') {
            l();
        } else {
            if (w.attachEvent) {
                w.attachEvent('onload', l);
            } else {
                w.addEventListener('load', l, false);
            }
        }
    })();</script>
<!-- {/literal} END JIVOSITE CODE -->

<!--suppress JSUnresolvedReference -->
<script type="text/javascript">(function () {
        if (window.wit_inited) return;
        window.wit_inited = true;
        let b = (typeof this.href != "undefined") ? this.href : document.location;
        b = b.toString().toLowerCase();
        const c = (window.WitgetData) ? "&userdata=" + JSON.stringify(window.WitgetData) : '';
        const a = document.createElement("script");
        a.type = "text/javascript";
        a.async = true;
        a.src = "//loader.witget.com/v2.4/334599cfd638c2ce9f840ef5757c94ee?ref=" + document.referrer + "&url=" + b + "&nc=" + Math.random() + c;
        const s = document.getElementsByTagName("script")[0];
        s.parentNode.insertBefore(a, s)
    })(); </script>

<?php echo "</div>"; ?>
<?php echo "</body>"; ?>
<?php echo "</html>"; ?>