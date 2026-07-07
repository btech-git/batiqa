<?php
    require_once(dirname(__FILE__)."/../../../dhtmlx/connector/grid_connector.php");
    require_once(dirname(__FILE__)."/../../../dhtmlx/connector/scheduler_connector.php");
    require_once(dirname(__FILE__)."/../../../dhtmlx/connector/db_phpyii.php");
 
       class EventController extends Controller {
          public function actionIndex()
          {
            $this->render('index');
          }
              // here you should place all your functions
			 public function actionGrid()
				{
					 $this->render('grid'); //loads the 'grid' view that we will create later
				}
				public function actionGrid_data()
				{
					 $grid = new GridConnector(Events::model(), "PHPYii");
					 $grid->configure("-", "event_id", "start_date, end_date, event_name");
					 $grid->render();
				}
				
       }
?>