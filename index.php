<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home-Page</title>
    <link rel="stylesheet" href="index.css">

      <style>

        ul {
          list-style-type: none;
          margin: 1;
          padding: 0;
          overflow: hidden;
          background-color:#fbefb5;
        }

        li {
          float: left;
        }

        li a {
          display: block;
          color: blue;
          text-align: center;
          padding: 14px 16px;
          text-decoration: none;
        }

        li a:hover {
          background-color: #111;
        }
      </style>
</head>
<body>

      <ul>
        <li><a class="active" href="#home">Home</a></li>
        <li><a href="#news">News</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#about">About</a></li>
      </ul>

  <div id="container">
  <?php include("header.php"); ?>

  <h1><i><ins>The 7 Wonders Of The World</ins></i></h1><br>

  <img src="7-wonders-of-the-world-005.webp" alt="7-wonders-of-the-world" width="1327" height="800"><br><br>

  <a href="https://www.worldatlas.com/places/7-wonders-of-the-world.html">For More Information....---- Wonder Of The World</a><br><br><br>

      <div class="para"><b>Over 2000 years ago</b>, Greek travelers compiled a list of the most incredible marvels they encountered, which would become famously known as The Seven Ancient Wonders of the World. However, with the Pyramids of Giza being the only original survivor,<i> a Swiss organization decided to take matters into its own hands and update the list. In 2001,</i> New7Wonders Foundation asked the public which places they thought were the world’s biggest wonders. After more than 100 million votes and deliberation between 200 potential candidates, <ins>these seven became the victors.</ins></p></div>

   <a href="https://youtu.be/W6AWgDrolB4?si=cZULcJExULoF5bBM">YOU TUBE MORE VIDEOS</a><br>
   <a href="https://youtu.be/mJCEVIiuiPc?si=WhSYA2qZxwpj6TRf">YOU TUBE MORE VIDEOS</a><br>
   <a href="https://youtu.be/86FyWTKzxpI?si=GVnM9xv23f5d9FQx">YOU TUBE MORE VIDEOS</a><br>

   <h2><ins>The 7 New Wonders Of The World</ins></h2>
         
        <div class="table">
          <table>
                <tr>
                  <th>Wonder</th>
                  <th>Location</th>
                  <th>Approximate Year Built</th>
                  <th>Approximate Visitors Per Year</th>
                </tr><br>

                <tr>
                  <td>Great Wall of China</td>
                  <td>China</td>
                  <td>700 BCE</td>
                  <td>10 Million</td>
                </tr>

                <tr>
                  <td>Chichén Itzá</td>
                  <td>Yucatán, Mexico</td>
                  <td>435 to 600 CE</td>
                  <td>2.5 Million</td>
                </tr>

                <tr>
                  <td>Petra</td>
                  <td>Ma'an, Jordan</td>
                  <td>312 BCE</td>
                  <td>900 Thousand</td>
                </tr>

                <tr>
                  <td>Machu Picchu</td>
                  <td>Cuzco Region, Peru</td>
                  <td>1450 CE</td>
                  <td>1.5 Million</td>
                </tr>

                <tr>
                  <td>Christ the Redeemer</td>
                  <td>Rio de Janeiro, Brazil</td>
                  <td>1931 CE</td>
                  <td>2 Million</td>
                </tr>

                <tr>
                  <td>Colosseum</td>
                  <td>Rome, Italy</td>
                  <td>80 CE</td>
                  <td>4 Million</td>
                </tr>

                <tr>
                  <td>Taj Mahal</td>
                  <td>Agra, India</td>
                  <td>1648 CE</td>
                  <td>7 to 8 Million</td>
                </tr>

          </table>
      </div><br><br>

  <h3><ins>If you would like to learn more about the Seven Wonders of the World, please fill out the form below and </ins> <highlight> <i> ---click in---</i></highlight></h3><br>

      <form action="article.php" method="POST" enctype="multipart/form-data">
        <div id="form">
          
          <label>Username:</label>
          <input type="text" name="username" required>

          <label>E-mail:</label>
          <input type="email" name="email" required>

          <label>Phone Number:</label>
          <input type="text" name="phone_number" required>

          <label>Country:</label>
          <input type="text" name="Country" required>

          <label>NIC Number:</label>
          <input type="text" name="nic_number" required><br><br><br>

          <label>Upload Image:</label>
          <input type="file" name="image" accept="image/*"><br><br>

          <button type="submit">CLICK IN->>></button><br>
      </form>

  

  <div id="content p-[20px]">
  <?php include("footer.php"); ?>
   
</body>
</html>