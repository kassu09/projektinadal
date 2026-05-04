<?php
/*
Plugin Name: Kaspar's Notice
Description: Plugin, mis kuvab lehe üleosas teatebari, mille saab kohandada admin paneeli kaudu.
Version: 1.0
Author: Kaspar
*/

// Lisame menüü admini paneelis
function kaspar_notice_menu() {
    add_menu_page(
        'Kaspar\'s Notice Settings', 
        'Kaspar\'s Notice', 
        'manage_options', 
        'kaspar-notice', 
        'kaspar_notice_settings_page', 
        'dashicons-admin-generic', 
        20
    );
}
add_action('admin_menu', 'kaspar_notice_menu');

// Admin lehe vormi kuvamine
function kaspar_notice_settings_page() {
    ?>
    <div class="wrap">
        <h1>Kaspar's Notice Settings</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('kaspar_notice_options_group');
            do_settings_sections('kaspar-notice');
            ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Teade</th>
                    <td><textarea name="kaspar_notice_text" rows="5" cols="50"><?php echo esc_textarea(get_option('kaspar_notice_text')); ?></textarea></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Taustavärv</th>
                    <td><input type="color" name="kaspar_notice_bg_color" value="<?php echo esc_attr(get_option('kaspar_notice_bg_color', '#000000')); ?>" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Tekstivärv</th>
                    <td><input type="color" name="kaspar_notice_text_color" value="<?php echo esc_attr(get_option('kaspar_notice_text_color', '#ffffff')); ?>" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Kuva ainult avalehel?</th>
                    <td>
                        <input type="checkbox" name="kaspar_notice_homepage_only" value="1" <?php checked(1, get_option('kaspar_notice_homepage_only'), true); ?> />
                        Kui valitud, kuvatakse teade ainult avalehel.
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Lisa seadete registreerimine
function kaspar_notice_register_settings() {
    register_setting('kaspar_notice_options_group', 'kaspar_notice_text');
    register_setting('kaspar_notice_options_group', 'kaspar_notice_bg_color');
    register_setting('kaspar_notice_options_group', 'kaspar_notice_text_color');
    register_setting('kaspar_notice_options_group', 'kaspar_notice_homepage_only');
}
add_action('admin_init', 'kaspar_notice_register_settings');

// Teate kuvamine kood
function kaspar_notice_display() {
    // Kontrolli, kas teade kuvatakse ainult avalehel
    if (get_option('kaspar_notice_homepage_only') && !is_front_page()) {
        return;
    }

    $text = get_option('kaspar_notice_text');
    $bg_color = get_option('kaspar_notice_bg_color', '#000000');
    $text_color = get_option('kaspar_notice_text_color', '#ffffff');

    if (empty($text)) {
        return;
    }

    ?>
    <div id="kaspar-notice" style="background-color: <?php echo esc_attr($bg_color); ?>; color: <?php echo esc_attr($text_color); ?>; text-align: center; padding: 10px; width: 100%; position: fixed; top: 0; left: 0; z-index: 9999;">
        <p><?php echo esc_html($text); ?></p>
        <button id="kaspar-notice-close" style="background: none; border: none; color: <?php echo esc_attr($text_color); ?>; font-size: 20px; cursor: pointer;">X</button>
    </div>
    <script>
        document.getElementById("kaspar-notice-close").onclick = function() {
            document.getElementById("kaspar-notice").style.display = "none";
        };
    </script>
    <?php
}
add_action('wp_footer', 'kaspar_notice_display');

// Salvestame teate kuvamise seisundi
function kaspar_notice_toggle_button() {
    if (is_front_page()) {
        ?>
        <button id="toggle-notice" style="position: fixed; bottom: 20px; left: 20px;">Peida teade</button>
        <script>
            document.getElementById('toggle-notice').onclick = function() {
                var notice = document.getElementById('kaspar-notice');
                if (notice.style.display === "none") {
                    notice.style.display = "block";
                    this.innerText = "Peida teade";
                } else {
                    notice.style.display = "none";
                    this.innerText = "Näita teadet";
                }
            };
        </script>
        <?php
    }
}
add_action('wp_footer', 'kaspar_notice_toggle_button');
