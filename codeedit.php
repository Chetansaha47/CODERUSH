<?php
session_start();
include("dashboard.php");
?>
   <title>Code Edit</title>
<!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Dashboard</h4>
                  <!-- <div class="quick-link-wrapper w-100 d-md-flex flex-md-wrap">
                    <ul class="quick-links">
                      <li><a href="#">ICE Market data</a></li>
                      <li><a href="#">Own analysis</a></li>
                      <li><a href="#">Historic market data</a></li>
                    </ul>
                    <ul class="quick-links ml-auto">
                      <li><a href="#">Settings</a></li>
                      <li><a href="#">Analytics</a></li>
                      <li><a href="#">Watchlist</a></li>
                    </ul>
                  </div> -->
                </div>
              </div>
              
            <!-- Page Title Header Ends-->
        </div>
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
                <div class="row flex-grow">
                <div class="col-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                        <h4 class="card-title">Coding edit form</h4>
                        <p class="card-description"> Enter your coding question </p>
                        <form class="forms-sample">

                          <div class="form-group">
                            <label for="exampleInputEmail1">Question</label>
                            <textarea cols="50" rows="8" class="form-control" id="exampleInputEmail1"   placeholder="Enter your question"></textarea>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword1">Possible Answer </label>
                            <ul>
                              <li>A<textarea cols="50" rows="8" class="form-control" id="exampleInputPassword1" placeholder="Enter answer 1"></textarea></li>
                              <li>B<textarea cols="50" rows="8" class="form-control" id="exampleInputPassword1" placeholder="Enter answer 2"></textarea></li>
                              <li>C<textarea cols="50" rows="8" class="form-control" id="exampleInputPassword1" placeholder="Enter answer 3"></textarea></li>
                              <li>D<textarea cols="50" rows="8" class="form-control" id="exampleInputPassword1" placeholder="Enter answer 4"></textarea></li></ul>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword1">Complexity </label>
                            <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Enter complxity for this problem">
                          </div>
                          <button type="submit" class="btn btn-success mr-2">Submit</button>
                          <button class="btn btn-light">Cancel</button>

                      </form>
                    </div>
                  </div>
                 </div>
            
   
      </div>
      </div>
      </div>
      </div>
      </div>
<?php include("footer.php")?>