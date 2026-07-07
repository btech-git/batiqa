<?php
/* @var $this LocationController */

	if(!isset($_SESSION['page']) || isset($_SESSION['page']))
	{	
		if($_SESSION['page']!="sumatera" && $_SESSION['page']!="kalimantan" && $_SESSION['page']!="sulawesi" && $_SESSION['page']!="papua" && $_SESSION['page']!="java" && $_SESSION['page']!="bali"){
			$_SESSION['page']="location";
		}
	}
	if(!isset($_SESSION['lang']))
	{	
		$_SESSION['lang']="Indonesia";
	}
	
	$this->pageTitle='Location :: ' . Yii::app()->name;
	
$this->breadcrumbs=array(
	'Location',
);
?>
<!--<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>-->
<h1><?php echo $this->id; ?></h1>

<?php
	$this->menu=array(
	array('label'=>'Create Hotel', 'url'=>array('create')),
	array('label'=>'Manage Hotel', 'url'=>array('admin')),
);?>

<!--FILTER-->
<?php
Yii::app()->clientScript->registerScript('search',
    "var ajaxUpdateTimeout;
    var ajaxRequest;
	 var category;
    $('input#string').keyup(function(){
        ajaxRequest = $(this).serialize();
        clearTimeout(ajaxUpdateTimeout);
        ajaxUpdateTimeout = setTimeout(function () {
            $.fn.yiiListView.update(
// this is the id of the CListView
                'ajaxListView',
                {data: ajaxRequest}
            )
        },
// this is the delay
        300);
    });
	 
	 $('.categoryFilter').change(function(){
    category = $('.categoryFilter').serialize();
    $.fn.yiiListView.update(
        'ajaxListView',
        {data: category}
    )
	});"
);?>

<div class="left one-third sidebar" style="width:25%">
<div class="filter form_default">
         	<div class="header">
            	<h2>Filter Your Results</h2>
               <div class="arrow right"></div>
            </div>
<?php
echo CHtml::beginForm(CHtml::normalizeUrl(array('location/index')), 'get', array('id'=>'filter-form'))
	 . CHtml::label('Hotel name contains', 'string')
    . CHtml::textField('string', (isset($_GET['string'])) ? $_GET['string'] : '', array('id'=>'string'))
    . CHtml::submitButton('GO', array('name'=>''))
    . CHtml::endForm();
	 

?>	 
</div>
<div class="filter form_default area">
         	<div class="header">
            	<h2>Hotel Area</h2>
               <div class="arrow right"></div>
            </div>
<?php
$category=array("Java"=>"Java","Sumatera"=>"Sumatera");
echo CHtml::beginForm(CHtml::normalizeUrl(array('location/index')), 'get', array('id'=>'filter-form-area'))
. CHtml::checkBoxList('category', (isset($_GET['category'])) ? $_GET['category'] : '', $category, 
    array(
        'class'=>'categoryFilter',
        )
    )
. CHtml::endForm();?>
</div>
</div>

<div class="two-third right" style="width:75%">


<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
	'sortableAttributes'=>array(
		'code'=>'Default',
        'name'=>'Hotel Name',
        'start_price',
    ),
	  'id'=>'ajaxListView',
)); ?>
</div>