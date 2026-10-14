<?php
/**
 * Lunar illumination for the almanac's day-by-day moon drawings.
 *
 * Low-precision geocentric positions of the Sun and Moon after Paul
 * Schlyter's "Computing planetary positions" (all longitude perturbation
 * terms included). Moon longitude is good to a few arcminutes, which puts
 * the illuminated fraction well within 0.5% of the exact value — more than
 * enough for a 40px drawing. Independent of the tabulated phase times, so
 * it also covers the days before the first and after the last listed phase.
 *
 * @package Indfir
 */

defined( 'ABSPATH' ) || exit;

/**
 * Illuminated fraction of the Moon's disc at a Unix timestamp.
 *
 * @param int $ts Unix timestamp (UTC).
 * @return array{k: float, waxing: bool, age: float} k = 0..1 lit fraction,
 *         waxing = lit limb on the right (evening Moon), age = days since new Moon.
 */
function indfir_moon_illumination( $ts ) {
	$d   = $ts / 86400 + 2440587.5 - 2451543.5; // Days since 2000 Jan 0.0.
	$rad = M_PI / 180;

	// --- Sun -----------------------------------------------------------
	$ws = 282.9404 + 4.70935e-5 * $d;
	$es = 0.016709 - 1.151e-9 * $d;
	$Ms = fmod( 356.0470 + 0.9856002585 * $d, 360 );
	$E  = $Ms + $es / $rad * sin( $Ms * $rad ) * ( 1 + $es * cos( $Ms * $rad ) );
	$xv = cos( $E * $rad ) - $es;
	$yv = sqrt( 1 - $es * $es ) * sin( $E * $rad );
	$lon_sun = atan2( $yv, $xv ) / $rad + $ws;
	$Ls      = $Ms + $ws; // Mean longitude.

	// --- Moon ----------------------------------------------------------
	$N  = 125.1228 - 0.0529538083 * $d;
	$i  = 5.1454;
	$w  = 318.0634 + 0.1643573223 * $d;
	$a  = 60.2666;
	$e  = 0.054900;
	$Mm = fmod( 115.3654 + 13.0649929509 * $d, 360 );

	$E = $Mm + $e / $rad * sin( $Mm * $rad ) * ( 1 + $e * cos( $Mm * $rad ) );
	for ( $n = 0; $n < 5; $n++ ) {
		$E = $E - ( $E - $e / $rad * sin( $E * $rad ) - $Mm ) / ( 1 - $e * cos( $E * $rad ) );
	}
	$xv = $a * ( cos( $E * $rad ) - $e );
	$yv = $a * sqrt( 1 - $e * $e ) * sin( $E * $rad );
	$v  = atan2( $yv, $xv ) / $rad;
	$r  = sqrt( $xv * $xv + $yv * $yv );

	$vw = ( $v + $w ) * $rad;
	$xh = $r * ( cos( $N * $rad ) * cos( $vw ) - sin( $N * $rad ) * sin( $vw ) * cos( $i * $rad ) );
	$yh = $r * ( sin( $N * $rad ) * cos( $vw ) + cos( $N * $rad ) * sin( $vw ) * cos( $i * $rad ) );
	$zh = $r * sin( $vw ) * sin( $i * $rad );
	$lon = atan2( $yh, $xh ) / $rad;
	$lat = atan2( $zh, sqrt( $xh * $xh + $yh * $yh ) ) / $rad;

	// Perturbations (degrees).
	$Lm = $Mm + $w + $N;
	$D  = ( $Lm - $Ls ) * $rad;
	$F  = ( $Lm - $N ) * $rad;
	$Mm_r = $Mm * $rad;
	$Ms_r = $Ms * $rad;
	$lon += -1.274 * sin( $Mm_r - 2 * $D )
		+ 0.658 * sin( 2 * $D )
		- 0.186 * sin( $Ms_r )
		- 0.059 * sin( 2 * $Mm_r - 2 * $D )
		- 0.057 * sin( $Mm_r - 2 * $D + $Ms_r )
		+ 0.053 * sin( $Mm_r + 2 * $D )
		+ 0.046 * sin( 2 * $D - $Ms_r )
		+ 0.041 * sin( $Mm_r - $Ms_r )
		- 0.035 * sin( $D )
		- 0.031 * sin( $Mm_r + $Ms_r )
		- 0.015 * sin( 2 * $F - 2 * $D )
		+ 0.011 * sin( $Mm_r - 4 * $D );
	$lat += -0.173 * sin( $F - 2 * $D )
		- 0.055 * sin( $Mm_r - $F - 2 * $D )
		- 0.046 * sin( $Mm_r + $F - 2 * $D )
		+ 0.033 * sin( $F + 2 * $D )
		+ 0.017 * sin( 2 * $Mm_r + $F );

	// Elongation from the Sun, and the phase from it.
	$dlon  = fmod( $lon - $lon_sun + 720, 360 );        // 0..360, 0 = new, 180 = full.
	$elong = acos( cos( $lat * $rad ) * cos( $dlon * $rad ) );
	$k     = ( 1 - cos( $elong ) ) / 2;

	return array(
		'k'      => $k,
		'waxing' => $dlon < 180,
		'age'    => $dlon / 360 * 29.530589,
	);
}

/**
 * SVG for one Moon drawing: the shared textured face (<symbol id="alm-luna-face">
 * must be in the document once) with the night side drawn over it.
 *
 * The terminator is half an ellipse whose x-radius is cos(phase); the shadow
 * path runs limb-to-limb along the dark side and back along the terminator.
 *
 * @param float  $k      Lit fraction 0..1.
 * @param bool   $waxing Lit limb on the right.
 * @param string $class  Extra class names.
 * @return string
 */
function indfir_moon_svg( $k, $waxing, $class = '' ) {
	$c  = 20;   // Centre.
	$r  = 19.4; // Slightly over the face radius so the limb is fully covered.
	$k  = max( 0, min( 1, $k ) );
	$cx = cos( acos( 1 - 2 * $k ) ); // = 1 - 2k, the terminator's signed x-radius.
	$rx = abs( $cx ) * $r;
	$top = sprintf( '%s,%s', $c, round( $c - $r, 2 ) );
	$bot = sprintf( '%s,%s', $c, round( $c + $r, 2 ) );
	// Limb arc: waxing → shadow on the left (sweep 0), waning → on the right (sweep 1).
	$limb_sweep = $waxing ? 0 : 1;
	// Terminator arc back to the top: bulges toward the lit side when the Moon is
	// mostly dark (cx > 0), toward the dark side when mostly lit (cx < 0).
	$term_sweep = ( $cx > 0 ) === $waxing ? 0 : 1;
	if ( $k > 0.995 ) {
		$path = ''; // Full: no shadow.
	} elseif ( $k < 0.005 ) {
		$path = sprintf( 'M%s A%s,%s 0 1 0 %s A%s,%s 0 1 0 %s Z', $top, $r, $r, $bot, $r, $r, $top );
	} else {
		$path = sprintf(
			'M%s A%s,%s 0 0 %d %s A%s,%s 0 0 %d %s Z',
			$top, $r, $r, $limb_sweep, $bot, round( $rx, 2 ), $r, $term_sweep, $top
		);
	}
	return sprintf(
		'<svg class="alm-luna%s" width="40" height="40" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><use href="#alm-luna-face"/>%s</svg>',
		$class ? ' ' . esc_attr( $class ) : '',
		$path ? '<path class="alm-luna__shade" d="' . esc_attr( $path ) . '"/>' : ''
	);
}
