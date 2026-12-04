<?php
include ('menu.php');
?>
 <style>

    .comparison-container {
      display: flex;
      border-radius: 16px;
	  padding: 26px;
      overflow: hidden;
    }

    .left-column {
      display: flex;
      flex-direction: column;
      width: 200px;
    }

    .left-column .label,
    .left-column .product-card {
      padding: 20px 10px;
      font-weight: bold;
      height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 5px;
      margin: 5px;
      background-color:#f7d348fa;
    }

    .product-column {
      flex: 1;
      background-color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .product-card {
      padding: 10px;	  
      text-align: center;
      background-color: #EAEAEA;
      width: calc(100% - 10px);
      height: 100px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      border-radius: 5px;
      margin: 5px;
    }

    .product-card img {
      max-height: 50px;
    }

    .product-card span {
      font-weight: bold;
    }

    .data-row {
      padding: 10px;
      height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      width: calc(100% - 10px);
      font-size: 14px;
      line-height: 1.4;
      padding: 0 10px;
      border-radius: 5px;
      margin: 5px;
      background-color: #F4F4F4;
    }

    .data-row img {
      height: 24px;
      margin: 0 5px;
    }

    .highlight {
      font-weight: bold;
      color: #000;
    }

    .label {
      border-radius: 5px !important;
    }
	.console{
		display: flex;
		position: relative;
		font-size: xxx-large;
		max-width: 100%;
		min-width: auto;
		align-self: stretch;
		flex-basis: auto;
		min-height: auto;
		align-items: center;
		flex-shrink: 0;
		color:white;
		padding-top: 75px;
		padding-bottom: 75px;
		justify-content: center;
		background-color:  black;
		background-image: none;
		font-weight: bold;
	}
  </style>
 <div class="console">
 KNOW YOUR WIRE
 </div>
<br>

<div class="comparison-container">
  <!-- Left Column (Labels) -->
  <div class="left-column">
    <div class="label">Frido Insoles</div>
    <div class="label">Types of Insole</div>
    <div class="label">Suitable For</div>
    <div class="label">Benefit</div>
    <div class="label">Problem Solved</div>
    <div class="label">Footwear</div>
    <div class="label">Ideal for (Activity Impact)</div>
  </div>

  <!-- Product 1 -->
  <div class="product-column">
    <div class="product-card" style="margin-bottom: 0.3rem;">
      <img src="img/otherbox.png" alt="Semi Rigid">
      <span>NORMAL</span>
    </div>
    <div class="data-row">Flat feet insole</div>
    <div class="data-row">Standing & walking</div>
    <div class="data-row">Arch correction</div>
    <div class="data-row">Flat feet pain, overpronation</div>
    <div class="data-row"><img src="https://i.ibb.co/9Yy5DFt/formal.png" alt="formal"> Formal, Casual</div>
    <div class="data-row"><span class="highlight">Low</span></div>
  </div>

  <!-- Product 2 -->
  <div class="product-column">
    <div class="product-card" style="margin-bottom: 0.3rem;">
      <img src="img/cgrade.png" alt="Rigid">
      <span>FR</span>
    </div>
    <div class="data-row">Flat feet insole</div>
    <div class="data-row">Sports, gym</div>
    <div class="data-row">Arch support</div>
    <div class="data-row">Arch pain, beginners</div>
    <div class="data-row"><img src="https://i.ibb.co/FYPn71x/sneaker.png" alt="sneakers"> Sneakers, Casual</div>
    <div class="data-row"><span class="highlight">Medium</span></div>
  </div>

  <!-- Product 3 -->
  <div class="product-column">
    <div class="product-card" style="margin-bottom: 0.3rem;">
      <img src="img/fclbox.png" alt="Sports">
      <span>NON-FR</span>
    </div>
    <div class="data-row">Sports insole</div>
    <div class="data-row">Running & gym</div>
    <div class="data-row">Injury prevention</div>
    <div class="data-row">Plantar fasciitis</div>
    <div class="data-row"><img src="https://i.ibb.co/jksHktF/sports.png" alt="sports"> Sports, Casual</div>
    <div class="data-row"><span class="highlight">High</span></div>
  </div>
    <!-- Product 4 -->
  <div class="product-column">
    <div class="product-card" style="margin-bottom: 0.3em;">
      <img src="img/box.png" alt="Sports">
      <span>SPARK SHIELD+</span>
    </div>
    <div class="data-row">Sports insole</div>
    <div class="data-row">Running & gym</div>
    <div class="data-row">Injury prevention</div>
    <div class="data-row">Plantar fasciitis</div>
    <div class="data-row"><img src="https://i.ibb.co/jksHktF/sports.png" alt="sports"> Sports, Casual</div>
    <div class="data-row"><span class="highlight">High</span></div>
  </div>
</div>


<?php
include ('footer.php');
?>
