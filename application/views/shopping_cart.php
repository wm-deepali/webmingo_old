<section class="non-index-section">
	<div class="payment-grad">
		<div class="container">
			<div class="payment-head">
				<div class="row justify-content-center">
					<div class="col-3">
						
					</div>
					<div class="col-6">
						<h5 class="host-plans-title-non-index"><span>Let's Finish Your Purchase</span></h5>
					</div>
					<div class="col-3">
						<p class="scr-icon-p">Secure Purchase <img src="<?php echo base_url(); ?>front/img/svgs/locked.svg" alt="">
						</p>
					</div>
				</div>
				<div class="row justify-content-center">

					<div class="col-10 prush-mat-val">
						<table class="table table-responsive checkout-table">
							<thead class="thead-inverse-prush">
								<tr>
									<th>item name</th>
									<th>item price</th>
								</tr>
							</thead>
							<tbody class="t-doby-prush">
								<tr>
									<td>
										<h5>OnePage Website <span>with Unlimited Web Hosting</span></h5>
									</td>
									<td>
										<h5><i class="fas fa-rupee-sign"></i> 3000 </h5>
									</td> 
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<div class="row justify-content-center">
					<div class="col-10 payment-method-cush-non">
						<h5>Payment Method</h5>
						<?php
						    $attributes=array('class' => 'form form-horizontal');
						    echo form_open_multipart('',$attributes);
						    ?>
						<div class="payment-medot-csh-h">
							<input type="hidden" name="book_id" value="<?php print_r($book_data[0]->id) ?>">
							<input type="hidden" name="amount" value="3000">
							<button type="submit" class="btn-method" name="pay_submit" value="Pay With Paypal"><i class="fab fa-paypal" aria-hidden="true"></i> Paypal</button>
							<!--<button type="submit" class="btn-method" name="pay_submit" value="Pay With Instamojo"><i class="far fa-credit-card" aria-hidden="true"></i> Instamojo</button>-->
						</div>
						<?php echo form_close(); ?>
					</div>
				</div>
				
			</div>
		</div>

	</div>
</section>