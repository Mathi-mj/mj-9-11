<?php
/**
 * The template for displaying single team
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package kulan
 */

get_header();

if ( class_exists('ACF') ) {
$hide_page_banner 		= get_field('hide_page_banner');
$banner_title 			= get_field('banner_title');
$banner_image 			= get_field('banner_image');
}else{
$hide_page_banner =  $banner_title = $banner_image = '';
}

if( !$banner_title){
$banner_title = get_the_title();
}
    if($hide_page_banner == false):
        ?>
        <!--  Start page header -->
        <section class="page__header position-relative">
            <div class="container">
                <div class="text-center" >
                    <div class="d-inline-flex justify-content-center gap-2 transprent__btn">
                        <?php kulan_breadcrumb_trail(); ?>
                    </div>
                    <h2 class="t__40"><?php echo esc_html($banner_title); ?></h2>
                </div>
            </div>
        </section>
        <!--  End page header -->
        <?php 
    endif;

    // Member Information
    if ( class_exists('ACF') ) {
        $facebook_icon              = get_field('facebook_icon');
        $facebook_url               = get_field('facebook_url');
        $twitter_icon               = get_field('twitter_icon');
        $twitter_url                = get_field('twitter_url');
        $instagram_icon             = get_field('instagram_icon');
        $instagram_url              = get_field('instagram_url');
        $linkedin_icon              = get_field('linkedin_icon');
        $linkedin_url               = get_field('linkedin_url');
        $single_page_top_title      = get_field('single_page_top_title');
        $member_info_title_01       = get_field('member_info_title_01');
        $member_info_content_1      = get_field('member_info_content_1');
        $member_info_title_02       = get_field('member_info_title_02');
        $member_info_content_2      = get_field('member_info_content_2');
        $member_info_title_03       = get_field('member_info_title_03');
        $member_info_content_3      = get_field('member_info_content_3');
        $member_info_title_04       = get_field('member_info_title_04');
        $member_info_content_4      = get_field('member_info_content_4');
        $member_info_title_05       = get_field('member_info_title_05');
        $member_info_content_5      = get_field('member_info_content_5');
        $member_area_shape_image    = get_field('member_area_shape_image');
        $member_contact_top_title   = get_field('member_contact_top_title');
        $member_contact_title       = get_field('member_contact_title');
        $shortcode                  = get_post_meta($post->ID,'member_contact_short_code',true);
        $contact_area_shape_image   = get_field('contact_area_shape_image');
        $company_partner_logo_1     = get_field('company_partner_logo_1');
        $company_partner_logo_2     = get_field('company_partner_logo_2');
        $company_partner_logo_3     = get_field('company_partner_logo_3');
        $company_partner_logo_4     = get_field('company_partner_logo_4');
        $company_partner_logo_5     = get_field('company_partner_logo_5');
        $company_partner_logo_6     = get_field('company_partner_logo_6');
        $company_partner_logo_7     = get_field('company_partner_logo_7');
        $company_partner_logo_8     = get_field('company_partner_logo_8');
        $company_partner_logo_9     = get_field('company_partner_logo_9');
        $company_partner_logo_10    = get_field('company_partner_logo_10');

    }else{
        $facebook_icon = $facebook_url = $twitter_icon = $twitter_url = $instagram_icon = $instagram_url = $linkedin_icon = $linkedin_url = $single_page_top_title = $member_info_title_01 = $member_info_content_1 = $member_info_title_02 = $member_info_content_2 = $member_info_title_03 = $member_info_content_3 = $member_info_title_04 = $member_info_content_4 = $member_info_title_05 = $member_info_content_5 = $member_area_shape_image = $member_contact_top_title = $member_contact_title = $shortcode = $contact_area_shape_image = $company_partner_logo_1 = $company_partner_logo_2 = $company_partner_logo_3 = $company_partner_logo_4 = $company_partner_logo_5 = $company_partner_logo_6 = $company_partner_logo_7 = $company_partner_logo_8 = $company_partner_logo_9 = $company_partner_logo_10 = '';
    } ?>

    <!-- Team Details start -->
    <section class="team__details py__130">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="single_team_info">
                        <?php if(has_post_thumbnail()): ?>
                            <img src="<?php the_post_thumbnail_url() ?>" alt="<?php the_title_attribute(); ?>">
                        <?php endif; ?>

                        <ul class="social__media pt__50 ">
                            <?php if($facebook_url): ?>
                                <li> <a href="<?php echo esc_url($facebook_url); ?>"> <i class="<?php echo esc_attr($facebook_icon); ?>"></i> </a> </li>
                            <?php endif; ?>
                            <?php if($twitter_url): ?>
                                <li> <a href="<?php echo esc_url($twitter_url); ?>"> <i class="<?php echo esc_attr($twitter_icon); ?>"></i> </a> </li>
                            <?php endif; ?>
                            <?php if($instagram_url): ?>
                                <li> <a href="<?php echo esc_url($instagram_url); ?>"> <i class="<?php echo esc_attr($instagram_icon); ?>"></i> </a> </li>
                            <?php endif; ?>
                            <?php if($linkedin_url): ?>
                                <li> <a href="<?php echo esc_url($linkedin_url); ?>"> <i class="<?php echo esc_attr($linkedin_icon); ?>"></i> </a> </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="info">
                        <?php if($single_page_top_title):?>
                            <p class="transparent__btn"><?php echo esc_html($single_page_top_title); ?></p>
                        <?php endif;?>

                        <h2 class="t__40 pt__30"><?php the_title();?></h2>
                        <div class="pt__35"><?php the_content();?></div>

                        <ul class="pt__50 ">
                            <li> <p><?php echo esc_html($member_info_title_01); ?></p> <span><?php echo esc_html($member_info_content_1); ?></span> </li>
                            <li> <p><?php echo esc_html($member_info_title_02); ?></p> <span><?php echo esc_html($member_info_content_2); ?></span> </li>
                            <li> <p><?php echo esc_html($member_info_title_03); ?></p> <span><?php echo esc_html($member_info_content_3); ?></span> </li>
                            <li> <p><?php echo esc_html($member_info_title_04); ?></p> <span><?php echo esc_html($member_info_content_4); ?></span> </li>
                            <li> <p><?php echo esc_html($member_info_title_05); ?></p> <span><?php echo esc_html($member_info_content_5); ?></span> </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div><!-- Shape start-->
            <?php if($member_area_shape_image):?>
                <img src="<?php echo esc_url($member_area_shape_image); ?>" alt="<?php esc_attr_e('Kulan Shape Image','kulan');?>" class="dots__shap">
            <?php endif;?>
        </div>
    </section>
    <!-- Team Details end -->

    <!-- Contact Start -->
    <section class="contact ">
        <div class="container">
            <div class="text-center">
                <?php if($member_contact_top_title):?>
                    <p class="transparent__btn"><?php echo esc_html($member_contact_top_title); ?></p>
                <?php endif;?>
                <h2 class="t__40 pt__30"><?php echo esc_html($member_contact_title); ?></h2>
            </div>

            <div class="contact__form pt__40">
                <?php echo do_shortcode($shortcode); ?><!-- Contact Form 7 Shortcode -->
            </div>
        </div>

        <div>
            <?php if($contact_area_shape_image):?>
                <img src="<?php echo esc_url($contact_area_shape_image); ?>" alt="<?php esc_attr_e('Kulan Shape Image','kulan');?>" class="rat__shap">
            <?php endif;?>
        </div>
    </section>
    <!-- Contact end -->

    <!-- partner start -->
    <div class="container py__130">
        <div class="partner">
            <div>
                <div class="  partner__wrapper">
                    <div class="partner__content">
                        <?php if($company_partner_logo_1):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_1); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_2):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_2); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_3):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_3); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_4):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_4); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_5):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_5); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_6):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_6); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_7):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_7); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_8):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_8); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_9):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_9); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                        <?php if($company_partner_logo_10):?>
                            <div class="slide"><img src="<?php echo esc_url($company_partner_logo_10); ?>" alt="<?php esc_attr_e('Kulan Partner Logo','kulan');?>" class="partner__logo"></div>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- partner End --> 

<?php
get_footer();