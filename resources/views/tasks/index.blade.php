@extends('layouts.app')

@section('content')
<div class="pagetitle">
  <h1 class="text-light fw-bold mb-1">InvestorOS — Morning Brief</h1>
  <p class="text-muted mb-0">Task</p>
</div>

<section class="section dashboard mt-4">

  {{-- Add task card --}}
  <div class="card bg-dark border-0 shadow-lg rounded-4 p-3 mb-4">
    <div class="card-body">
      <form id="taskForm" method="POST" action="{{ route('tasks.store') }}" class="row gx-2 gy-2 align-items-end">
        @csrf
        <div class="col-md-5">
          <label class="form-label text-secondary small">Task Title</label>
          <input type="text" name="title" required 
                 placeholder="Masalan: Investitsiya memo tayyorlash" 
                 class="form-control input-modern" />
        </div>

        <div class="col-md-2">
          <label class="form-label text-secondary small">Priority</label>
          <select name="priority" class="form-select input-modern">
            <option value="high">🔥 High</option>
            <option value="medium" selected>⭐ Medium</option>
            <option value="low">☑️ Low</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label text-secondary small">Due Date</label>
          <input type="date" name="due_date" class="form-control input-modern" />
        </div>

        <div class="col-md-2 d-flex">
          <button id="addBtn" class="btn btn-gradient w-100 rounded-pill">
            ➕ Add
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- Tasks grid --}}
  <div class="row" id="tasksGrid">
    @forelse($tasks as $task)
      <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
        <article class="task-card">
          <div class="card-top d-flex justify-content-between align-items-center mb-2">
            <h5 class="card-title fw-bold mb-0">{{ $task->title }}</h5>
            <span class="badge priority-badge {{ $task->priority }}">
              {{ ucfirst($task->priority) }}
            </span>
          </div>
          <p class="text-secondary small mb-2">{{ $task->description ?? '—' }}</p>
          <small class="text-muted">📅 {{ $task->due_date ?? '—' }}</small>
        </article>
      </div>
    @empty
      <div class="col-12">
        <div class="empty-state">
          <div class="empty-illu">🚀</div>
          <h4 class="text-light">Hech qanday topshiriq yo‘q</h4>
          <p class="text-secondary">Yangi vazifani yuqoridagi forma orqali qo‘shing.</p>
        </div>
      </div>
    @endforelse
  </div>

</section>

<style>
  /* Inputs */
  .input-modern {
    background: transparent; 
    border:1px solid rgba(255,255,255,0.1); 
    color:#e6eef8; 
    border-radius:28px; 
    padding:10px 14px;
  }
  .input-modern:focus {
    outline:none; 
    box-shadow: 0 6px 20px rgba(79,70,229,0.2); 
    border-color: rgba(79,70,229,0.6);
  }

  /* Buttons */
  .btn-gradient {
    background: linear-gradient(45deg,#2563eb,#7c3aed); 
    color:#fff; 
    border:none; 
    padding:10px 14px; 
    transition: all .3s;
  }
  .btn-gradient:hover { 
    opacity:.9; 
    transform: translateY(-2px); 
  }

  /* Task card */
  .task-card {
    background: linear-gradient(135deg,#1f1f2e,#15151f); 
    border-radius:14px; 
    padding:18px; 
    color:#e6eef8;
    box-shadow: 0 6px 20px rgba(0,0,0,0.6);
    border:1px solid rgba(255,255,255,0.05);
    transition: transform .8s cubic-bezier(.22,.61,.36,1), 
                box-shadow .8s cubic-bezier(.22,.61,.36,1);
  }
  .task-card:hover { 
    transform: translateY(-8px) scale(1.02); 
    box-shadow: 0 20px 40px rgba(0,0,0,0.7); 
  }

  /* Priority badge */
  .priority-badge { padding:6px 12px; border-radius:999px; font-size:.8rem; font-weight:600; }
  .priority-badge.high { background: #dc3545; }
  .priority-badge.medium { background: #ffc107; color:#111; }
  .priority-badge.low { background: #28a745; }

  /* Empty state */
  .empty-state { text-align:center; padding:40px; border-radius:12px; background:rgba(255,255,255,0.03); }
  .empty-illu { font-size:42px; margin-bottom:8px; }

  /* Responsive fixes */
  @media (max-width: 992px) {
    #tasksGrid .col-md-6 { flex: 0 0 50%; max-width: 50%; }
  }
  @media (max-width: 576px) {
    #tasksGrid .col-sm-12 { flex: 0 0 100%; max-width: 100%; }
  }
</style>
@endsection
