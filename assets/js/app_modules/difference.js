var difference = function() {
	return {

		init : function () {
			this.bindUI();
		},

		bindUI : function() {
			var self = this;
	    
			$('.btn-edit-plus').on('click', function() {
			var vrnoa=$(this).data('transporter_id');
			var qty1=$(this).data('transporter2_id');
			var balance=$(this).data('transporter3_id');
			if(balance<0)
			{
                alert("Balance While Be Subtracted Only")
			}
			else
			{
				var qty = parseInt(-qty1)+parseInt(balance);
				self.balance(vrnoa,balance,qty);
			}
		
			
		});

		$('.btn-edit-minus').on('click', function() {
			var vrnoa=$(this).data('transporter_id');
			var qty1=$(this).data('transporter2_id');
			var balance=$(this).data('transporter3_id');
			if(balance<0)
			{
				var qty =parseInt(-qty1);
				self.balance(vrnoa,balance,qty);
			}
			else
			{
				alert("Balance While Be Added Only")
			}
		});
		$('.btnPrint').on('click', function(e) {
			e.preventDefault();
	        
			window.open(base_url + 'index.php/stockadjustreport/report', "Stock Report", 'width=1000, height=842');
		
		});

		},
		
		balance: function(vrnoa,balance,qty) {
	
			$.ajax({
				url : base_url + 'index.php/difference/balance',
				type : 'POST',
				data : {'vrnoa':vrnoa,'balance':balance,'qty':qty},
				dataType : 'JSON',
				success : function(data) {
					if (data === 'false') {
						alert('No data found');
					} else {
						alert('Balance successfully');
						location.reload();
					}
				}, error : function(xhr, status, error) {
					console.log(xhr.responseText);
				}
			});
		},	

		showAllRows : function (){
			var oSettings = purchase.dTable.fnSettings();
			oSettings._iDisplayLength = 50000;
		
			purchase.dTable.fnDraw();
		},
	}
};


var difference = new difference();
difference.init();