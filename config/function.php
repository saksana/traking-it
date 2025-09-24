<?php

require 'connect.php';

function validate($inputData)
{
    global $con;
    $validateData = mysqli_real_escape_string($con, $inputData);
    return trim($validateData);
}


function insert($table, $data)
{
    global $con;
    $columns = array_keys($data);
    $finalColumns = implode(',', $columns);
    $values = array_values($data);
    $finalValues = "'" . implode("','", $values) . "'";

    $query = "INSERT INTO $table ($finalColumns) VALUES ($finalValues)";
    $result = mysqli_query($con, $query);
    return $result;
}

function update($tableName, $id, $data, $wherecolumn)
{
    global $con;
    $table = validate($tableName);
    $id = validate($id);
    $updateDataString = "";
    $column = validate($wherecolumn);

    foreach ($data as $columns => $value) {
        $updateDataString .= $columns . '=' . "'$value',";
    }
    $finalUpdateData = substr(trim($updateDataString), 0, -1);
    $query = "UPDATE $table SET $finalUpdateData WHERE $column='$id'";
    $result = mysqli_query($con, $query);
    return $result;
}

function getAll($table)
{
    global $con;
    $query = "SELECT * FROM $table";
    $result = mysqli_query($con, $query);
    return $result;
}

function getByID($table, $columns, $id, $parm)
{
    global $con;
    $query = "SELECT * FROM $table WHERE $columns = '$id' $parm";
    $result = mysqli_query($con, $query);
    return $result;
}

function dmyDate($date)
{
    $newdate = date("d/m/Y", strtotime($date));
    return $newdate;
}

function getData($table, $columns, $id)
{
    global $con;
    $query = "SELECT * FROM $table WHERE $columns = '$id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    return $row;
}

function getQuery($query)
{
    global $con;
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    return $row;
}

function deleteData($table, $column, $id)
{
    global $con;
    $id = validate($id);
    $sql = "delete from $table where $column = $id";
    return mysqli_query($con, $sql);
}

function countData($table, $columns, $where, $id, $parm)
{
    global $con;
    $sql = "SELECT COUNT($columns) from $table WHERE $where = '$id' $parm";
    $result = mysqli_query($con,$sql);
    return mysqli_fetch_row($result);
}
