<nav class='navbar navbar-expand-lg navbar-light bg-dark'>
	<div class='container-fluid'>
		<button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#sidebar' aria-controls='nav' aria-expanded='false' aria-label='Toggle navigation'>
			<i class='fa fa-bars text-white'></i>
		</button>
		<div class='collapse navbar-collapse' id='sidebar'>
		<ul class='navbar-nav d-block'>
			<li class='nav-item h5 text-center'>
				<a class='nav-link text-light active ' aria-current='page'>DASHBOARD</span></a>
			</li>
			<li class='nav-item mb-1'>
				<a class='btn btn-dark text-light' href='index.php'><i class='fa fa-home' aria-hidden='true'></i> HOME</a>
			</li>
			<li class='nav-item mb-1'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds1" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-user' aria-hidden='true'></i> STUDENT
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds1">
						<li><a class="dropdown-item" href="student_add.php">ADD</a></li>
						<li><a class="dropdown-item" href="student_view.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<li class='nav-item mb-1'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds2" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-university' aria-hidden='true'></i> ATTENDANCE
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds2">
						<li><a class="dropdown-item" href="manage_attendance.php">MANAGE</a></li>
						<li><a class="dropdown-item" href="view_attendance_report.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<li class='nav-item mb-1'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds3" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-book' aria-hidden='true'></i> ASSIGNMENT
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds3">
						<li><a class="dropdown-item" href="assignment_add.php">ADD</a></li>
						<li><a class="dropdown-item" href="assignment_view.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<li class='nav-item mb-1'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds4" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-book' aria-hidden='true'></i> COURSE MATERIAL
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds4">
						<li><a class="dropdown-item" href="material_add.php">ADD</a></li>
						<li><a class="dropdown-item" href="material_view.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<li class='nav-item mb-1'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds5" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-book' aria-hidden='true'></i> CLASS
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds5">
						<li><a class="dropdown-item" href="class_add.php">ADD</a></li>
						<li><a class="dropdown-item" href="class_view.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<!-- <li class='nav-item'>
				<a class='nav-link text-light' href=''><i class='fa fa-' aria-hidden='true'></i> VIEW</a>
			</li> -->
			<li class='nav-item mb-1'>
				<a class='btn btn-dark text-danger' onclick="return confirm('Are You Sure to Logout ?')" href='./logout.php'><i class='fa fa-sign-out' aria-hidden='true'></i> LOGOUT</a>
			</li>
		</ul>
		</div>
	</div>
</nav>