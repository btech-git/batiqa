<?php
$this->breadcrumbs=array(
	'Promos'=>array('index'),
	'Create',
);

/*$this->dataProviders = Hotel::model()->findAll();
$this->hotelWidget=array(
        array('name'=>'code', 'header'=>'Hotel ID', 'type'=>'raw','value' => //'CHtml::link(CHtml::encode($data->ID),array("hotel/update","id"=>$data->ID),array("class"=>"search-button"))',),
		  'CHtml::link(CHtml::encode($data->id ,array("hotel/view","id"=>$data->id))',),
        array('name'=>'name', 'header'=>'Hotel Name', 'type'=>'raw','value'=> 'CHtml::link(CHtml::encode($data->name),array("hotel/view","id"=>$data->id))'),
);
 * 
 */

$this->menu=array(
	array('label'=>'List Promo', 'url'=>array('index')),
	array('label'=>'Manage Promo', 'url'=>array('admin')),
);
?>

<?php echo $this->renderPartial('_form', array('model'=>$model, 'hotels'=>$hotels)); ?>