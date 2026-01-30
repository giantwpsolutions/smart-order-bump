<?php 
function sobp_WoocommerceDeactivationAlert()
{
?>
    <div class="notice notice-error is-dismissible">
        <p>
            <?php esc_html_e(
                'WooCommerce is deactivated! The "Smart Order Bump" plugin requires WooCommerce to function properly. Please reactivate WooCommerce.',
                'smart-order-bump'
            ); ?>
        </p>
    </div>
<?php
}