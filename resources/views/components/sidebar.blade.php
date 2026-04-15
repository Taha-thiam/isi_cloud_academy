<aside class="sidebar" style="
    width: 245px;
    min-width: 245px;
    background: #fff;
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    top: 0;
    left: 0;
    z-index: 100;
    overflow-y: auto;
    box-shadow: var(--shadow);
">
    <div class="sb-logo" style="padding: 1.1rem 1.1rem .8rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 9px;">
        <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #1e40af, #f97316); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px; color: #fff;">ISI</div>
        <div>
            <div style="font-size: 13.5px; font-weight: 800; color: var(--text); letter-spacing: -0.3px;">ISI Cloud</div>
            <div style="font-size: 10px; color: var(--text3);">Academy · Keur Massar</div>
        </div>
    </div>

    <div class="sb-user" style="padding: .75rem 1rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 9px;">
        <div style="width: 33px; height: 33px; border-radius: 50%; background: linear-gradient(135deg, #1e40af, #f97316); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 11px; color: #fff; flex-shrink: 0;">
            {{ auth()->user()->initials }}
        </div>
        <div style="flex: 1; overflow: hidden;">
            <div style="font-size: 12.5px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                {{ auth()->user()->full_name }}
            </div>
            <div style="font-size: 10px; color: var(--text3);">{{ auth()->user()->classe ?? '—' }}</div>
        </div>
        <div class="sb-role {{ auth()->user()->niveau }}" style="font-size: 10px; padding: 2px 7px; border-radius: 10px; font-weight: 700;
            @if(auth()->user()->isAdmin()) background: #eef1fb; color: #1e40af;
            @elseif(auth()->user()->niveau === 'bachelor') background: #eff6ff; color: #2563eb;
            @else background: #fff7ed; color: #ea580c; @endif">
            {{ auth()->user()->isAdmin() ? 'Admin' : ucfirst(auth()->user()->niveau) }}
        </div>
    </div>

    <div class="nav-sec" style="padding: .75rem .75rem .25rem;">
        <div class="nav-lbl" style="font-size: 10px; font-weight: 700; letter-spacing: 1.2px; color: var(--text3); text-transform: uppercase; padding: 0 .5rem .4rem;">Étudiant</div>

        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight: 500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('dashboard') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
            <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">📊</span>Tableau de bord
        </a>

        <a href="{{ route('quiz.setup') }}" class="nav-item {{ request()->routeIs('quiz.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight: 500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('quiz.*') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
            <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">🎯</span>Passer un quiz
        </a>

        <a href="{{ route('history.index') }}" class="nav-item {{ request()->routeIs('history.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight:500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('history.*') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
            <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">📋</span>Mes résultats
        </a>
    </div>

    @if(auth()->user()->isAdmin())
        <div class="nav-sec" style="padding: .75rem .75rem .25rem;">
            <div class="nav-lbl" style="font-size: 10px; font-weight: 700; letter-spacing: 1.2px; color: var(--text3); text-transform: uppercase; padding: 0 .5rem .4rem;">Administration</div>

            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight: 500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('admin.users.*') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
                <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">👥</span>Étudiants
            </a>

            <a href="{{ route('admin.perf.index') }}" class="nav-item {{ request()->routeIs('admin.perf.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight: 500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('admin.perf.*') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
                <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">📈</span>Performances
            </a>

            <a href="{{ route('admin.sessions.index') }}" class="nav-item {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight: 500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('admin.sessions.*') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
                <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">🗃️</span>Toutes sessions
            </a>

            <a href="{{ route('admin.questions.index') }}" class="nav-item {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 9px; padding: 8px 11px; border-radius: var(--rs); cursor: pointer; color: var(--text2); font-size: 13px; font-weight: 500; transition: all .15s; margin-bottom: 2px; text-decoration: none; {{ request()->routeIs('admin.questions.*') ? 'background: #eef1fb; color: #1e40af; font-weight: 700;' : '' }}">
                <span class="nav-icon" style="font-size: 15px; min-width: 18px; text-align: center;">❓</span>Questions
            </a>
        </div>
    @endif

    <div class="sb-bottom" style="margin-top: auto; padding: .75rem; border-top: 1px solid var(--border);">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout" style="width: 100%; padding: 8px; border-radius: var(--rs); background: #fff; border: 1.5px solid var(--border2); color: var(--text2); font-family: inherit; font-size: 13px; font-weight: 500; cursor: pointer; transition: all .15s;" onmouseover="this.style.borderColor='#fca5a5'; this.style.color='#dc2626'; this.style.background='#fff5f5';" onmouseout="this.style.borderColor='var(--border2)'; this.style.color='var(--text2)'; this.style.background='#fff';">↩ Déconnexion</button>
        </form>
    </div>
</aside>
