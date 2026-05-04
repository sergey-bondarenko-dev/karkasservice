<?php /** @noinspection HtmlUnknownTarget */

use Carbon_Fields\Container\Theme_Options_Container;
use Carbon_Fields\Field;
use Carbon_Fields\Container;

add_action( 'carbon_fields_register_fields', 'tb457_attach_theme_options' );
function tb457_attach_theme_options(): void {
	Container::make_theme_options( 'Настройки темы' )
	         ->add_tab( 'Общие', array(
		         Field::make_image( 'logo', 'Логотип' )
		              ->set_value_type( 'id' )
		              ->set_help_text( 'Рекомендуемый размер логотипа - 100х100, формат - svg' ),
		         Field::make_textarea( 'reqs', 'Реквизиты' )->set_width( 50 ),
		         Field::make_textarea( 'address', 'Адрес' )->set_width( 50 ),
		         Field::make_textarea( 'work_time', 'Время работы' ),
		         Field::make_text( 'email', 'Почта' )
		              ->set_attribute( 'type', 'email' ),
		         Field::make_complex( 'phones', 'Телефоны' )
		              ->add_fields( array(
			              Field::make_image( 'phone_image', 'Иконка' )
			                   ->set_value_type( 'url' )
			                   ->set_help_text( 'Загрузите иконку, которая будет отображаться рядом с номером. Рекомендуемый размер - 32х32' ),
			              Field::make_text( 'phone', 'Телефон' )
		              ) )
		              ->set_layout( 'tabbed-vertical' )
		              ->set_header_template( '<%- phone %>' ),
		         Field::make_complex( 'socials', 'Соц. сети' )
		              ->add_fields( array(
			              Field::make_text( 'link', 'Ссылка' ),
			              Field::make_image( 'icon_id', 'Иконка' )
			                   ->set_value_type( 'id' ),
			              Field::make_text( 'label', 'Название' )
		              ) )
		              ->set_layout( 'tabbed-vertical' )
		              ->set_header_template( '<%- label %>' ),
	         ) )
	         ->add_tab( 'Шапка', array(
		         Field::make_textarea( 'header_title', 'Заголовок в шапке' )
	         ) )
	         ->add_tab( 'Подвал', array(
		         Field::make_complex( 'links', 'Ссылки' )
		              ->add_fields( array(
			              Field::make_text( 'link', 'Ссылка' ),
			              Field::make_image( 'icon_id', 'Иконка' )
			                   ->set_value_type( 'id' ),
			              Field::make_text( 'label', 'Название' )
		              ) )
		              ->set_layout( 'tabbed-vertical' )
		              ->set_header_template( '<%- label %>' )
	         ) )
	         ->add_tab( 'Дополнительно', array(
		         Field::make_checkbox( 'is_byn_price', 'Добавить цену в BYN' ),
		         Field::make_text( 'byn_rate', 'Курс BYN по отношению к $' )
		              ->set_attribute( 'type', 'number' )
		              ->set_conditional_logic( array(
			              array(
				              'field'   => 'is_byn_price',
				              'value'   => true,
				              'compare' => '=',
			              )
		              ) ),
		         Field::make_text( 'org_name', 'Название организации' )
		              ->set_width( 50 ),
		         Field::make_text( 'org_city', 'Город' )
		              ->set_width( 50 ),
		         Field::make_text( 'org_country', 'Код страны (например, BY)' )
		              ->set_width( 50 )
		              ->set_default_value( 'BY' ),
		         Field::make_text( 'org_email', 'Email организации' )
		              ->set_width( 50 )
		              ->set_default_value( 'info@samreshu.by' ),
		         Field::make_text( 'brand_name', 'Название бренда' )
		              ->set_width( 50 )
		              ->set_default_value( 'СамРешу' )
	         ) );
}

function tb457_logo( string $class_name = '' ): string {
	$logo_id = carbon_get_theme_option( 'logo' );

	return wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => $class_name ) );
}

function tb457_requisites( bool $br = true ): string {
	return $br ?
		nl2br( carbon_get_theme_option( 'reqs' ) ) :
		carbon_get_theme_option( 'reqs' );
}

function tb457_address( bool $br = true ): string {
	return $br ?
		nl2br( carbon_get_theme_option( 'address' ) ) :
		carbon_get_theme_option( 'address' );
}

function tb457_email(): string {
	$email = carbon_get_theme_option( 'email' );

	return "<a class='theme-email' href='mailto:$email'>$email</a>";
}

function tb457_work_time( bool $br = true ): string {
	return $br ?
		nl2br( carbon_get_theme_option( 'work_time' ) ) :
		carbon_get_theme_option( 'work_time' );
}

function tb457_phones( int $limit = 0, bool $with_icon = true ): string {
	$phones = carbon_get_theme_option( 'phones' );

	$html = '';
	foreach ( $phones as $index => $phone ) {
		if ( $limit > 0 && $index > $limit - 1 ) {
			break;
		}
		ob_start();

		$phone_number = $phone['phone'];
		$tel          = preg_replace( "/\D+/", '', $phone_number );
		$image_src    = $phone['phone_image'];

		?>

        <a href="tel:<?php echo $tel; ?>">
			<?php if ( $image_src && $with_icon ) : ?>
                <img src="<?php echo $image_src; ?>" width="32" height="32" alt="">
			<?php endif; ?>
            <span><?php echo esc_html( $phone_number ); ?></span>
        </a>

		<?php

		$html .= ob_get_clean();
	}

	return $html;
}

function tb457_socials( string $class_name = '' ): string {
	$socials = carbon_get_theme_option( 'socials' );

	$html = '';
	foreach ( $socials as $social ) {
		$html .= sprintf(
			"
					<a href='%s' class='d-inline-block %s' aria-label='%s' title='%s'>
						<img src='%s' width='32' height='32' alt=''>
					</a>\n",
			$social['link'],
			$class_name,
			$social['label'],
			$social['label'],
			wp_get_attachment_image_src( $social['icon_id'], 'full' )[0]
		);
	}

	return $html;
}

function tb457_footer_links( string $class_name = '' ): string {
	$links = carbon_get_theme_option( 'links' );

	$html = '';
	foreach ( $links as $link ) {
		$html .= sprintf(
			"
					<a href='%s' class='%s' aria-label='%s' title='%s'>%s</a>\n",
			$link['link'],
			$class_name,
			$link['label'],
			$link['label'],
			wp_get_attachment_image( $link['icon_id'], 'full' )
		);
	}

	return $html;
}

function tb457_get_byn_settings(): array {
	$cache = wp_cache_get( 'byn_settings', 'theme' );

	if ( $cache !== false ) {
		return $cache;
	}

	$cache = [
		'enabled' => (bool) carbon_get_theme_option( 'is_byn_price' ),
		'rate'    => floatval( carbon_get_theme_option( 'byn_rate' ) ),
	];

	wp_cache_set( 'byn_settings', $cache, 'theme' );

	return $cache;
}


add_action( 'carbon_fields_theme_options_container_saved', function () {
	$logo_id = carbon_get_theme_option( 'logo' );

	if ( $logo_id ) {
		set_theme_mod( 'custom_logo', $logo_id );
	}

	wp_cache_delete( 'byn_settings', 'theme' );
} );

add_action( 'customize_save_after', function () {
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		carbon_set_theme_option( 'logo', $logo_id );
	}
} );
