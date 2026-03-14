<?php

namespace app\controller;

use app\BaseController;
use app\model\Teacher;
use app\model\Evaluation;
use think\facade\Request;

class Teacher extends BaseController
{
    public function index()
    {
        $teachers = Teacher::withCount('evaluations')->select();
        return view('teacher/index', ['teachers' => $teachers]);
    }
    
    public function detail($id)
    {
        $teacher = Teacher::with('evaluations.user')->find($id);
        return view('teacher/detail', ['teacher' => $teacher]);
    }
    
    public function evaluate()
    {
        if (!$this->user) {
            return $this->error('请先登录');
        }
        
        if (Request::isPost()) {
            $data = Request::post();
            
            Evaluation::create([
                'user_id' => $this->user->id,
                'teacher_id' => $data['teacher_id'],
                'activity_id' => $data['activity_id'],
                'score' => $data['score'],
                'content' => $data['content'],
                'is_liked' => $data['is_liked'] ?? 0
            ]);
            
            return $this->success('评价成功');
        }
    }
    
    public function like($id)
    {
        if (!$this->user) {
            return $this->error('请先登录');
        }
        
        $evaluation = Evaluation::where('user_id', $this->user->id)->where('teacher_id', $id)->find();
        if ($evaluation) {
            $evaluation->is_liked = 1;
            $evaluation->save();
        } else {
            Evaluation::create([
                'user_id' => $this->user->id,
                'teacher_id' => $id,
                'is_liked' => 1,
                'score' => 5
            ]);
        }
        
        return $this->success('点赞成功');
    }
}