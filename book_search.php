<html>
    <head>
        <meta http-equiv="content-type" content="text/html; charset=unicode UTF-8" />
        <title>book search</title>

        <link href="insert.css" rel="stylesheet" type="text/css" />
    </head>

    <body>
        
<form action="book_search_comit.php?action=<?php
             echo $_GET['action']; ?>&title=book||book_id=<?php
  echo $_GET['book_id']; ?>" method="post">

  <div id="UILabel">Type in bookid, title and click "Search"</div><br>
  <input class="form_tfield" type="text" name="keyword" value="" /><br><br>

  <select name="search_type" >
                     <option value="all" selected>Search by Keyword...</option>
                     <option value="book_id">Search by book id</option>
                      <option value="title">Search by title</option>
                              </select><br><br>
<input type="submit" value="Search" />
<input  type="reset" value="Clear all" />

</form>


                       </body>
</html>


