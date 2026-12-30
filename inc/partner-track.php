<?php
if ( ! defined( 'ABSPATH' ) || empty( $vits ) ) {
	return;
}
$vits_partner_logos = array(
	array( 'file' => '/assets/partners.svg', 'alt' => 'ASUS, Acer, HP, Wolfvision, Lenovo, Dell, Hewlett Packard Enterprise and Intel', 'class' => 'partner-strip' ),
	array( 'file' => '/assets/partners/amd.png', 'alt' => 'AMD', 'class' => '' ),
	array( 'file' => '/assets/partners/aten.png', 'alt' => 'ATEN', 'class' => '' ),
	array( 'file' => '/assets/partners/lg.png', 'alt' => 'LG', 'class' => '' ),
	array( 'file' => '/assets/partners/prama.png', 'alt' => 'PRAMA', 'class' => '' ),
	array( 'file' => '/assets/partners/commscope.png', 'alt' => 'CommScope', 'class' => '' ),
	array( 'file' => '/assets/partners/4thewall.png', 'alt' => '4TheWall', 'class' => '' ),
);
$vits_partner_row = '';
foreach ( $vits_partner_logos as $logo ) {
	$class = trim( 'partner-logo ' . $logo['class'] );
	$vits_partner_row .= '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $vits . $logo['file'] ) . '" alt="' . esc_attr( $logo['alt'] ) . '">';
}
?>
<div class="partner-marquee">
  <div class="partner-row"><?php echo $vits_partner_row; ?></div>
  <div class="partner-row" aria-hidden="true"><?php echo $vits_partner_row; ?></div>
</div>
