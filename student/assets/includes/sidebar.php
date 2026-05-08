<nav class='navbar navbar-expand-lg navbar-light bg-dark'> 
	<div class='container-fluid'>
		<button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#sidebar' aria-controls='nav' aria-expanded='false' aria-label='Toggle navigation'>
			<i class='fa fa-bars text-white'></i>
		</button>
		<div class='collapse navbar-collapse' id='sidebar'>
		<ul class='navbar-nav d-block'>
			<li class='nav-item h5 text-center'>
				<a class='nav-link text-light active ' aria-current='page'>DASHBORAD</span></a>
			</li>
			<li class='nav-item'>
				<a class='nav-link text-light' href='index.php'><i class='fa fa-home' aria-hidden='true'></i> HOME</a>
			</li>
			<li class='nav-item'>
				<a class='nav-link text-light' href='view_attendance_report.php'><i class='bx bxs-book'></i> VIEW ATTENDANCE</a>
			</li>
			<li class='nav-item'>
				<a class='nav-link text-light' href='view_material.php'><i class='fa fa-book' aria-hidden='true'></i> VIEW MATERIALS</a>
			</li>
			<li class='nav-item'>
				<a class='nav-link text-light' href='view_assignment.php'><i class='fa fa-sticky-note' aria-hidden='true'></i> VIEW ASSIGNMENTS</a>
			</li>
			<li class='nav-item'>
				<a class='nav-link text-danger' onclick="return confirm('Are You Sure to Logout ?')" href='./logout.php'><i class='fa fa-sign-out' aria-hidden='true'></i> LOGOUT</a>
			</li>
		</ul>
		</div>
	</div>
</nav>