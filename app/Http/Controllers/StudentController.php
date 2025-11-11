<?php

namespace App\Http\Controllers;
use App\Models\Student;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    function add(Request $request){
        $student=new Student();
        $student->name=$request->name;
        $student->email=$request->email;
        $student->phone=$request->phone;
        $student->save();
        if($student){
            return redirect('list');
        }else{
            return "Operation failed";
        }
        
    }

     function list(){
            $studentData=Student::all();
            return view('list-student',['students'=>$studentData]);
        }

        function delete($id){
            $isDeleted=Student::destroy($id);
            if($isDeleted){
               return redirect('list');
            }
        }

        function edit($id){
            $student=Student::find($id);
            return view('edit',['data'=>$student]);
        }

        function editStudent(Request $request, $id){
             $student=Student::find($id);
            $student->name=$request->name;
            $student->email=$request->email;
            $student->phone=$request->phone;
            if($student->save()){
                return redirect('list');
            }else{
                return "Upadte Failed";
            }
            return $request;


        }
}
