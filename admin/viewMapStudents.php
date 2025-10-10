<?php
session_start();
if( !isset($_SESSION['user_type']) ) {
    header("location:" . $_SESSION['base_url'] . 'student/index.php');
} else if (isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "student") {
  header("location:" . $_SESSION['base_url'] . "student/container.php");
} else if (isset($_SESSION['user_type']) &&  $_SESSION['user_type'] != 'admin' && $_SESSION['user_type'] == "teacher") {
  $_SESSION['view_f'] == 1 ? header("location:" . $_SESSION['base_url'] . "container.php") : header("location:" . $_SESSION['base_url'] . "editprofile.php");
}else {
	include_once "connection.php";
	//require_once 'SimpleXLSXGen.php';
	$category = '';
	//$lineData[] = array('Class Rol', 'University Roll', 'Name', 'Department', 'Admission Year', 'Mail Id', 'Phone No.'); 

	if (isset($_POST['get_record'])) {
		$examcode = $_POST['examcode'];
		$category = $_POST['category'];
	} else {
		$_POST['examcode'] = '';
		$row['examid'] = '';
	}
	//$sel = "SELECT * from exam_link";
	//$rs=$con->query($sel);
?>

	<title>Exam-Student Map</title>
	<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
	<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>



	<script src="    https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>

	<script src="sheet.js"></script>

	<?php
	include 'dashboard.php';
	$_SESSION['examcode'] = '';
	?>

	<div class="main-panel">
		<div class="content-wrapper">
			<!-- Page Title Header Starts-->
			<div class="row page-title-header">
				<div class="col-12">
					<div class="page-header">
						<h4 class="page-title">STUDENT-EXAM INFORMATION</h4>
					</div>
				</div>
				<form action="" method="post" enctype="multipart/form-data" class="row g-3" style="text-align: left;" name="form1" id="form1">
					<div class="col-md-6">
						<label for="examcode" class="form-label">Exam Code</label><br>
						<select id="examcode" class="form-select form-control" name="examcode">
							<option selected>--SELECT HERE--</option>
							<?php
							$sel = "SELECT * from exam_link";
							$rs = $conn->query($sel);
							while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
								echo "<option value=\"{$row['examid']}\"";
								if ($_POST['examcode'] == $row['examid']) {
									echo 'selected="selected"';
								}
								echo ">{$row['examid']}</option>";
							}
							?>
						</select><br>
					</div>
					<div class="col-md-6">
						<label for="ename" class="form-label">Category</label>
						<input type="text" class="form-control" id="category" name="category" value="<?php echo $category; ?>" readonly="readonly">
					</div>
					<div class="col-md-12">
						<input type="submit" name="get_record" value="Get Record" class="btn btn-info">
					</div>
				</form>
				<div class="form-group row">
					<div class="col-md-12">
						<button type="button" class="btn btn-success" onclick="exportExcel();">Generate Excel</button>
						<button type="button" class="btn btn-danger" onclick="exportPdf('<?php echo $examcode; ?>');">Generate PDF</button>
					</div>
				</div>
				<br><br>
				<?php
				if (isset($_SESSION['status'])) {
					echo $_SESSION['status'];
					unset($_SESSION['status']);
				}
				?>

				<br><br>
				<?php
				if (isset($_POST['get_record'])) {
					$examcode = $_POST['examcode'];
					$_SESSION['examcode'] = $_POST['examcode'];
					$_SESSION['category'] = $_POST['category'];

					// if($category == "all")
					// {
					// 	$qry1 = "SELECT * FROM tab_userprof INNER JOIN category_student ON tab_userprof.email = category_student.sid where cname='Technical MCQ Test' order by tab_userprof.admission_year DESC";
					// }
					// else
					// {
					$qry1 = "SELECT * FROM tab_userprof INNER JOIN category_student ON tab_userprof.email = category_student.sid where cname='$examcode' order by tab_userprof.admission_year DESC";
					//}
					echo $qry1;
					$res = $conn->query($qry1);
				?>

					<table id="tab_record" class="table table_data">
						<thead class="thead-dark">
							<tr>
								<th scope="col">Class Roll</th>
								<th scope="col">University Roll</th>
								<th scope="col">Name</th>
								<th scope="col">Department</th>
								<th scope="col">Admission Year</th>
								<th scope="col">Mail Id</th>
								<th scope="col">Phone No.</th>
							</tr>
						</thead>
						<tbody>
							<div>
								<?php
								$count = $res->rowCount();
								if ($count > 0) {
									while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
								?>
										<tr>
											<td><?php echo $row['classroll']; ?></td>
											<td><?php echo $row['uniroll']; ?></td>
											<td><?php echo $row['studentname']; ?></td>
											<td><?php echo $row['dept']; ?></td>
											<td><?php echo $row['admission_year']; ?></td>
											<td><?php echo $row['studentmail']; ?></td>
											<td><?php echo $row['phoneno']; ?></td>
										</tr>
								<?php
									}
								} else {
									echo "<center><h4 class='page-title' >No students found</h4></center>";
								}
								?>
						</tbody>

					</table>
			</div>
		<?php
				}
		?>
		</div>
	</div>
	</div>

	</div><!-- /#wrapper -->


	<script type="text/javascript" src="jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/TableExport/5.2.0/js/tableexport.min.js"></script>
	<script>
		// Extract PDF
		//window.jsPDF = window.jspdf.jsPDF;

		function exportPdf(examcode) {
			var pdf = new jsPDF();
			//var name = "Student-Exam Record-"+examcode
			//alert(name);

			pdf.text(60, 20, "Student-Exam Record for Examid " + examcode);
			pdf.autoTable({
				html: '#tab_record',
				startY: 25,
				theme: 'grid',
				columnStyles: {
					0: {
						cellWidth: 22
					},
					1: {
						cellWidth: 22
					},
					2: {
						cellWidth: 30
					},
					3: {
						cellWidth: 23
					},
					4: {
						cellWidth: 22
					},
					5: {
						cellWidth: 40
					},
					6: {
						cellWidth: 23
					}
				},
				bodyStyles: {
					lineColor: [1, 1, 1]
				},
				styles: {
					minCellHeight: 10
				}
			});
			window.open(URL.createObjectURL(pdf.output("blob")))
		}



		/*$("#pdf").on("click",function(){
			$("#tab_record").tableHTMLExport({
				type: 'pdf',
				filename: 'Student-Exam.pdf'
			});
			$("#tab_record").tableHTMLExport({type:'pdf',filename:'tablaLicencias.pdf',ignoreColumns:'.acciones,#primero',ignoreRows: '#ultimo'});
		});*/

		// Export Excel
		function exportExcel() {
			const fileName = 'Student-Exam.xlsx';
			const table = document.getElementById("tab_record")
			const wb = XLSX.utils.table_to_book(table)
			XLSX.writeFile(wb, fileName)
		}

		// click on examid textbox generate category	
		$(function() {
			$("#examcode").change(function() {
				var examid = $("#examcode option:selected").text();
				$.ajax({
					type: "GET",
					url: "dataAjax.php?examid=" + examid,
					dataType: "html",
					success: function(data) {
						$("#category").val(data);
					}
				});
			});
		});

		// Checkbox selection
		$(document).ready(function() {
			$('#select_all').on('click', function() {
				if (this.checked) {
					$('.checkbox').each(function() {
						this.checked = true;
					});
				} else {
					$('.checkbox').each(function() {
						this.checked = false;
					});
				}
			});

			$('.checkbox').on('click', function() {
				if ($('.checkbox:checked').length == $('.checkbox').length) {
					$('#select_all').prop('checked', true);
				} else {
					$('#select_all').prop('checked', false);
				}
			});
		});
	</script>
	</div>
	</div>
	</div>
	</div>

<?php include("footer.php");
} ?>