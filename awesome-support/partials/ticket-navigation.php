<header class="wpas-ticket-buttons-top nk-block-head">
	<div class="nk-block-between">
		<div class="nk-block-head-content">
			<!--?php the_title( '<h3 class="nk-block-title page-title">', '</h3>' ); ?-->
			<ul class="nk-block-tools g-3">
				<li class="nk-block-tools-opt d-none d-sm-block">
					<?php wpas_make_button( __( 'My Tickets', 'awesome-support' ), array( 'type' => 'link', 'link' => wpas_get_tickets_list_page_url(), 'class' => 'wpas-btn wpas-btn-default wpas-link-ticketlist btn btn-white btn-outline-light' ) ); ?>
				</li>
				<li class="nk-block-tools-opt d-none d-sm-block">
					<?php wpas_make_button( __( 'Open a ticket', 'awesome-support' ), array( 'type' => 'link', 'link' => wpas_get_submission_page_url(), 'class' => 'wpas-btn wpas-btn-default wpas-link-ticketnew btn btn-white btn-outline-light' ) ); ?>
				</li>
			</ul>
		</div>
		<div class="nk-block-head-content">
			<div class="toggle-wrap nk-block-tools-toggle">
				<a href="#" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu">
					<em class="icon ni ni-menu-alt-r"></em>
				</a>
				<div class="toggle-expand-content" data-content="pageMenu">
					<ul class="nk-block-tools g-3">
						<!--li class="nk-block-tools-opt d-none d-sm-block">
							<?php apply_filters( 'wpas_frontend_add_nav_buttons', null ); ?>
						</li-->
						<li class="nk-block-tools-opt d-none d-sm-block">
							<?php wpas_make_button( __( 'Logout', 'awesome-support' ), array( 'type' => 'link', 'link' => wpas_get_logout_redirect(), 'class' => 'wpas-btn wpas-btn-default wpas-link-logout btn btn-white btn-outline-light' ) ); ?>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</header>