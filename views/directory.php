<?php
	
	$ltple = LTPLE_Client::instance();

	$links = get_post_meta($post->ID,'directory_form',true) ? $ltple->directory->get_directory_links($post) : array();

	echo get_header();

		include($ltple->views . '/navbar.php');
		
		// output directory
			
		echo'<div id="gallery_wrapper" class="wrapper">';

			echo '<div id="sidebar">';
			
				echo'<div class="gallery_type_title gallery_head">' . __('Directory','live-template-editor-directory') . '</div>';

				echo'<div id="gallery_sidebar" style="padding:0 4px 0 5px;">';
					
					echo $ltple->admin->display_field( array(
			
						'type'				=> 'form',
						'id'				=> 'directory_form',
						'name'				=> 'directory_form',
						'action' 			=> '',
						'method' 			=> 'post',
						'description'		=> ''
						
					),$post,false);

				echo'</div>';
						
			echo'</div>';

			echo'<div id="content" class="library-content" style="border-left: 1px solid #ddd;background:#fbfbfb;padding-bottom:0;">';

				echo'<div class="tab-content">';

					echo '<div id="directory-' . $post->post_name . '">';
					
						echo'<ul class="nav nav-pills nav-resizable" role="tablist">';

							if ( !empty($ltple->directory->list) ){
								
								foreach( $ltple->directory->list as $directory ){
						
									echo'<li role="presentation"' . ( $directory->post_name == $post->post_name ? ' class="active"' : '' ) . '><a href="' . get_permalink( $directory ) . '" role="tab">'.strtoupper(str_replace('-',' ',$directory->post_name)).'</a></li>';
								}
							}
								
							if( !empty($links) ){

								echo'<li role="presentation"><a href="#directory-links">' . esc_html(sprintf(__('ALL (%s)','live-template-editor-directory'),number_format_i18n(count($links)))) . '</a></li>';
							}

						echo'</ul>';
					
						echo'<style>

							#content.library-content {

								overflow-y:auto !important; /* the list is under the cards */
							}
						
							table {
						
								font-size:15px;
								
							}
							
							.fixed-table-toolbar {
								
								margin-top: -48px;
								margin-bottom: -6px;
								display: inline-block;
								float: right;
							}
							
							.fixed-table-container {
								
								border:none !important;
							}
							
						</style>';
					
						// get directory
						
						if( $form = get_post_meta($post->ID, 'directory_form', true) ){
					
							// get table fields
							
							$fields = array(
				
								array(

									'field' 	=> 'item',
									'sortable' 	=> 'false',
									'content' 	=> '',
								),					
							);
				
							// get table of results

							$ltple->api->get_table(
							
								$ltple->urls->api . 'ltple-directory/v1/' . $post->post_name . '?' . http_build_query($_POST, '', '&amp;'), 
								$fields, 
								$trash		= false,
								$export		= false,
								$search		= true,
								$toggle		= false,
								$columns	= false,
								$header		= true,
								$pagination	= 'scroll',
								$form		= false,
								$toolbar 	= 'toolbar',
								$card		= true,
								$itemHeight	= 275, 
								$fixedHeight= true, 
								$echo		= true,
								$pageSize	= $ltple->directory->per_page
							);	

							// plain list of the members

							if( !empty($links) ){

								echo'<nav id="directory-links" class="directory-links" aria-label="' . esc_attr($post->post_title) . '" style="padding:30px 20px;background:#fff;border-top:1px solid #ddd;">';

									echo'<h1 style="font-size:20px;margin:0 0 15px;">' . esc_html(sprintf(__('All %1$s (%2$s)','live-template-editor-directory'),$post->post_title,number_format_i18n(count($links)))) . '</h1>';

									echo'<ul style="list-style:none;margin:0;padding:0;columns:220px;column-gap:25px;">';

										foreach( $links as $link ){

											echo'<li style="padding:4px 0;break-inside:avoid;"><a href="' . esc_url($link['url']) . '">' . esc_html($link['name']) . '</a></li>';
										}

									echo'</ul>';

								echo'</nav>';
							}
						}
					
					echo'</div>';
				
				echo'</div>';
				
			echo'</div>';	

		echo'</div>';			

	echo get_footer();