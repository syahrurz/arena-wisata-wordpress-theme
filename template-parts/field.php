<?php
/**
 * Satu kolom form: label, input, dan tempat pesan error.
 *
 * Argumen: name, label, type (text|email|tel|number|date|textarea|select),
 * id, placeholder, autocomplete, required, value, options (untuk select), class.
 *
 * @package FreshConsultant
 */

$a = wp_parse_args( $args, array(
	'type'         => 'text',
	'placeholder'  => '',
	'autocomplete' => 'off',
	'required'     => false,
	'value'        => '',
	'options'      => array(),
	'class'        => '',
) );

$fc_id     = isset( $a['id'] ) ? $a['id'] : 'f-' . $a['name'];
$fc_error  = $fc_id . '-error';
$fc_common = sprintf(
	'id="%1$s" name="%2$s" class="input" aria-describedby="%3$s"%4$s',
	esc_attr( $fc_id ),
	esc_attr( $a['name'] ),
	esc_attr( $fc_error ),
	$a['required'] ? ' required aria-required="true"' : ''
);
// Keyboard yang pas di HP untuk tiap jenis isian.
$fc_extra = array(
	'email'  => ' inputmode="email" spellcheck="false" autocapitalize="off"',
	'tel'    => ' inputmode="tel"',
	'number' => ' inputmode="numeric" min="1" max="1000"',
);
?>
<div class="field <?php echo esc_attr( $a['class'] ); ?>">
	<label class="field__label" for="<?php echo esc_attr( $fc_id ); ?>">
		<?php echo esc_html( $a['label'] ); ?>
		<?php if ( $a['required'] ) : ?>
			<span class="field__req" aria-hidden="true">*</span>
		<?php endif; ?>
	</label>

	<?php if ( 'textarea' === $a['type'] ) : ?>
		<textarea <?php echo $fc_common; // phpcs:ignore WordPress.Security.EscapeOutput -- disusun dari bagian yang sudah di-escape. ?> rows="3" placeholder="<?php echo esc_attr( $a['placeholder'] ); ?>"><?php echo esc_textarea( $a['value'] ); ?></textarea>
	<?php elseif ( 'select' === $a['type'] ) : ?>
		<div class="select-wrap">
			<select <?php echo $fc_common; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
				<option value=""><?php echo esc_html( $a['placeholder'] ); ?></option>
				<?php foreach ( $a['options'] as $fc_option ) : ?>
					<option value="<?php echo esc_attr( $fc_option ); ?>" <?php selected( $a['value'], $fc_option ); ?>><?php echo esc_html( $fc_option ); ?></option>
				<?php endforeach; ?>
			</select>
			<?php echo fc_icon( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	<?php else : ?>
		<input <?php echo $fc_common; // phpcs:ignore WordPress.Security.EscapeOutput ?> type="<?php echo esc_attr( $a['type'] ); ?>" value="<?php echo esc_attr( $a['value'] ); ?>" placeholder="<?php echo esc_attr( $a['placeholder'] ); ?>" autocomplete="<?php echo esc_attr( $a['autocomplete'] ); ?>"<?php echo isset( $fc_extra[ $a['type'] ] ) ? $fc_extra[ $a['type'] ] : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php endif; ?>

	<p class="field__error" id="<?php echo esc_attr( $fc_error ); ?>"></p>
</div>
