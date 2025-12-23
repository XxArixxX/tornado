<?php
/*
 * @package Classic Bakery
 */


 function classic_bakery_admin_enqueue_scripts() {
    wp_enqueue_style( 'classic-bakery-admin-style', esc_url( get_template_directory_uri() ).'/css/addon.css' );
}
add_action( 'admin_enqueue_scripts', 'classic_bakery_admin_enqueue_scripts' );

function classic_bakery_theme_info_menu_link() {

    $classic_bakery_theme = wp_get_theme();
    add_theme_page(
        /* translators: 1: Theme name. */
        sprintf( esc_html__( 'Welcome to %1$s', 'classic-bakery' ), $classic_bakery_theme->get( 'Name' )),
        esc_html__( 'Theme Demo Import', 'classic-bakery' ),
        'edit_theme_options',
        'classic-bakery',
        'classic_bakery_theme_info_page'
    );
}
add_action( 'admin_menu', 'classic_bakery_theme_info_menu_link' );

function classic_bakery_theme_info_page() {

    $classic_bakery_theme = wp_get_theme();
    ?>
<div class="wrap theme-info-wrap">
    <h1><?php printf( esc_html__( 'Welcome to %1$s', 'classic-bakery' ), esc_html($classic_bakery_theme->get( 'Name' ))); ?>
    </h1>
    <p class="theme-description">
    <?php esc_html_e( 'Do you want to configure this theme? Look no further, our easy-to-follow theme documentation will walk you through it.', 'classic-bakery' ); ?>
    </p>
    <div class="columns-wrapper clearfix theme-demo">
        <div class="column column-quarter clearfix start-box"> 
            <div class="demo-import">
                <div class="theme-name">
                    <h2><?php echo esc_html( $classic_bakery_theme->get( 'Name' ) ); ?></h2>
                    <p class="version"><?php esc_html_e( 'Version', 'classic-bakery' ); ?>: <?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?></p>	
                </div>
                <?php
                    $classic_bakery_demo_content_file = apply_filters(
                        'classic_bakery_demo_content_path',
                        get_parent_theme_file_path( '/inc/demo-content.php' )
                    );
                    require $classic_bakery_demo_content_file;             
                ?>               
                <div id="demo-import-loader">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/status.gif'); ?>" alt="<?php echo esc_attr( 'Loading...', 'classic-bakery'); ?>" />
                </div>
            </div>
        </div>
        <div class="column column-half clearfix">
            <div class="important-link">
                <div class="main-box columns-wrapper clearfix">

                    <div class="themelink column column-half column-border clearfix">
                        <p><strong><?php esc_html_e( 'Free Theme Documentation', 'classic-bakery' ); ?></strong></p>
                        <p><?php esc_html_e( 'Need more details? Please check our full documentation for detailed theme setup.', 'classic-bakery' ); ?></p>
                        <a href="<?php echo esc_url( CLASSIC_BAKERY_THEME_DOCUMENTATION ); ?>" target="_blank">
                        <?php esc_html_e( 'Documentation', 'classic-bakery' ); ?>
                        </a>
                    </div>

                    <div class="themelink column column-half column-padding clearfix">
                        <p><strong><?php esc_html_e( 'Need Help?', 'classic-bakery' ); ?></strong></p>
                        <p><?php esc_html_e( 'Go to our support forum to help you out in case of queries and doubts regarding our theme.', 'classic-bakery' ); ?></p>
                        <a href="<?php echo esc_url( CLASSIC_BAKERY_SUPPORT ); ?>" target="_blank">
                        <?php esc_html_e( 'Contact Us', 'classic-bakery' ); ?>
                        </a>
                    </div>
                </div>
                <hr>
                <div class="main-box columns-wrapper clearfix">

                    <div class="themelink column column-half column-border clearfix">
                        <p><strong><?php esc_html_e( 'Pro version of our theme', 'classic-bakery' ); ?></strong></p>
                        <p><?php esc_html_e( 'Are you excited for our theme? Then we will proceed for pro version of theme.', 'classic-bakery' ); ?></p>
                        <a class="get-premium" href="<?php echo esc_url( CLASSIC_BAKERY_PREMIUM_PAGE ); ?>" target="_blank">
                        <?php esc_html_e( 'Get Premium', 'classic-bakery' ); ?>
                        </a>
                    </div>

                    <div class="themelink column column-half column-padding clearfix">
                        <p><strong><?php esc_html_e( 'Leave us a review', 'classic-bakery' ); ?></strong></p>
                        <p><?php esc_html_e( 'Are you enjoying our theme? We would love to hear your feedback.', 'classic-bakery' ); ?></p>
                        <a href="<?php echo esc_url( CLASSIC_BAKERY_REVIEW ); ?>" target="_blank">
                        <?php esc_html_e( 'Rate This Theme', 'classic-bakery' ); ?>
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <div class="column column-quarter clearfix start-box"> 
            <div class="bundle-info">
                <img src="<?php echo esc_url( get_template_directory_uri().'/images/bundle.png'); ?>" alt="<?php echo esc_attr( 'screenshot', 'classic-bakery'); ?>" class="bundle-image"/>
                <div class="bundle-content themelink">
                    <h3><?php esc_html_e( 'WordPress Theme Bundle', 'classic-bakery' ); ?></h3>
                    <small><b><?php esc_html_e( 'Get access to a collection of 100+ stunning WordPress themes for just $99 — featuring designs for every business niche!', 'classic-bakery' ); ?></small></b>
                    <a class="get-premium" href="<?php echo esc_url( CLASSIC_BAKERY_BUNDLE_PAGE ); ?>" target="_blank">
                    <?php esc_html_e( 'Get Bundle at 20% OFF', 'classic-bakery' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div id="getting-started">
        <div class="section">
            <h3><?php 
            /* translators: %s: Theme name. */
            printf( esc_html__( 'Getting started with %s', 'classic-bakery' ),
            esc_html($classic_bakery_theme->get( 'Name' ))); ?></h3>
            <div class="columns-wrapper clearfix">
                <div class="column column-half clearfix">
                    <div class="section themelink">
                        <div class="">
                            <a class="" href="<?php echo esc_url( CLASSIC_BAKERY_PREMIUM_PAGE ); ?>" target="_blank"><?php esc_html_e( 'Get Premium', 'classic-bakery' ); ?></a>
                            <a href="<?php echo esc_url( CLASSIC_BAKERY_PRO_DEMO ); ?>" target="_blank"><?php esc_html_e( 'View Demo', 'classic-bakery' ); ?></a>
                            <a class="get-premium" href="<?php echo esc_url( CLASSIC_BAKERY_BUNDLE_PAGE ); ?>" target="_blank"><?php esc_html_e( 'Bundle of 100+ Themes at $99', 'classic-bakery' ); ?></a>
                        </div>
                        <div class="theme-description-1"><?php echo esc_html($classic_bakery_theme->get( 'Description' )); ?></div>
                    </div>
                </div>
                <div class="column column-half clearfix">
                    <img src="<?php echo esc_url( $classic_bakery_theme->get_screenshot() ); ?>" alt="<?php echo esc_attr( 'screenshot', 'classic-bakery'); ?>"/>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div id="theme-author">
      <p><?php
        /* translators: 1: Theme name, 2: Author name, 3: Call to action text. */
        printf( esc_html__( '%1$s is proudly brought to you by %2$s. If you like this theme, %3$s :)', 'classic-bakery' ),
            esc_html($classic_bakery_theme->get( 'Name' )),
            '<a target="_blank" href="' . esc_url( 'https://www.theclassictemplates.com/', 'classic-bakery' ) . '">classictemplate</a>',
            '<a target="_blank" href="' . esc_url(CLASSIC_BAKERY_REVIEW ) . '" title="' . esc_attr__( 'Rate it', 'classic-bakery' ) . '">' . esc_html_x( 'rate it', 'If you like this theme, rate it', 'classic-bakery' ) . '</a>'
        );
        ?></p>
    </div>
</div>
<?php
}
?>