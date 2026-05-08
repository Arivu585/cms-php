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
			<li class='nav-item'>
				<a class='nav-link text-light' href='index.php'><i class='fa fa-home' aria-hidden='true'></i> HOME</a>
			</li>
			<li class='nav-item'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds1" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-user' aria-hidden='true'></i> STAFF
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds1">
						<li><a class="dropdown-item" href="add_staff.php">ADD</a></li>
						<li><a class="dropdown-item" href="view_staff.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<li class='nav-item'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds2" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-university' aria-hidden='true'></i> DEPARTMENT
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds2">
						<li><a class="dropdown-item" href="add_department.php">ADD</a></li>
						<li><a class="dropdown-item" href="view_department.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<li class='nav-item'>
				<div class="dropdown">
					<a class="btn btn-dark dropdown-toggle" href="#" role="button" id="dds3" data-bs-toggle="dropdown" aria-expanded="false">
					<i class='fa fa-book' aria-hidden='true'></i> SUBJECT
					</a>
					<ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dds3">
						<li><a class="dropdown-item" href="add_subject.php">ADD</a></li>
						<li><a class="dropdown-item" href="view_subject.php">VIEW</a></li>
					</ul>
				</div>
			</li>
			<!-- <li class='nav-item'>
				<a class='nav-link text-light' href=''><i class='fa fa-' aria-hidden='true'></i> VIEW</a>
			</li> -->
			<li class='nav-item'>
				<a class='nav-link text-danger' onclick="return confirm('Are You Sure to Logout ?')" href='./logout.php'><i class='fa fa-sign-out' aria-hidden='true'></i> LOGOUT</a>
			</li>
		</ul>
		</div>
	</div>
</nav>