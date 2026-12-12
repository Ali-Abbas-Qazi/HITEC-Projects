format PE Console 4.0
entry start

include 'win32a.inc'

; ==============================================================================
; PROJECT: Pattern and Sequence Generator
; DEVELOPERS: Musaib Khan, Ali Abbas Qazi, Muhammad Ameer Khan
; ==============================================================================

section '.text' code readable executable

start:
    invoke system, color_cmd
    invoke system, cls_cmd      ; Clear screen ONLY ONCE at startup

main_menu:
    invoke printf, header
    invoke printf, menu_str

    invoke _getch
    mov [choice], al

    movzx eax, al
    invoke printf, char_alpha, eax

    cmp [choice], '9'
    je exit_program

    cmp [choice], '1'
    jl invalid_input
    cmp [choice], '8'
    jg invalid_input

    invoke printf, prompt_size
    invoke _getch
    
    mov [size], al
    movzx eax, al
    invoke printf, char_alpha, eax

    mov al, [size]
    sub al, '0'             
    mov [size], al

    invoke printf, newline
    invoke printf, newline

    mov al, [choice]
    cmp al, '1'
    je pattern_1_triangle
    cmp al, '2'
    je pattern_2_inverted
    cmp al, '3'
    je pattern_3_hollow
    cmp al, '4'
    je pattern_4_solid
    cmp al, '5'
    je seq_1_numbers
    cmp al, '6'
    je seq_2_alphabet
    cmp al, '7'
    je seq_3_even
    cmp al, '8'
    je seq_4_odd

invalid_input:
    invoke printf, err_msg
    jmp pause_and_loop

; ==============================================================================
; GEOMETRIC PATTERNS (1-4)
; ==============================================================================

pattern_1_triangle:
    mov esi, 1
.r1:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c1:
    cmp edi, esi
    jg .n1
    invoke printf, char_star
    inc edi
    jmp .c1
.n1:
    invoke printf, newline
    inc esi
    jmp .r1

pattern_2_inverted:
    movzx esi, byte [size]
.r2:
    cmp esi, 0
    je pause_and_loop
    mov edi, 1
.c2:
    cmp edi, esi
    jg .n2
    invoke printf, char_star
    inc edi
    jmp .c2
.n2:
    invoke printf, newline
    dec esi
    jmp .r2

pattern_3_hollow:
    mov esi, 1
.r3:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c3:
    movzx eax, byte [size]
    cmp edi, eax
    jg .n3
    cmp esi, 1
    je .p_star
    cmp esi, eax
    je .p_star
    cmp edi, 1
    je .p_star
    cmp edi, eax
    je .p_star
    invoke printf, char_space
    jmp .cont
.p_star:
    invoke printf, char_star
.cont:
    inc edi
    jmp .c3
.n3:
    invoke printf, newline
    inc esi
    jmp .r3

pattern_4_solid:
    mov esi, 1
.r4:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c4:
    movzx eax, byte [size]
    cmp edi, eax
    jg .n4
    invoke printf, char_star
    inc edi
    jmp .c4
.n4:
    invoke printf, newline
    inc esi
    jmp .r4

; ==============================================================================
; MATHEMATICAL SEQUENCES (5-8)
; ==============================================================================

seq_1_numbers:
    mov esi, 1
.r5:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c5:
    cmp edi, esi
    jg .n5
    invoke printf, char_num, edi
    inc edi
    jmp .c5
.n5:
    invoke printf, newline
    inc esi
    jmp .r5

seq_2_alphabet:
    mov esi, 1
.r6:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c6:
    cmp edi, esi
    jg .n6
    mov eax, 64
    add eax, edi
    invoke printf, char_alpha_sp, eax
    inc edi
    jmp .c6
.n6:
    invoke printf, newline
    inc esi
    jmp .r6

seq_3_even:
    mov esi, 1
.r7:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c7:
    cmp edi, esi
    jg .n7
    mov eax, edi
    add eax, edi
    invoke printf, char_num, eax
    inc edi
    jmp .c7
.n7:
    invoke printf, newline
    inc esi
    jmp .r7

seq_4_odd:
    mov esi, 1
.r8:
    movzx eax, byte [size]
    cmp esi, eax
    jg pause_and_loop
    mov edi, 1
.c8:
    cmp edi, esi
    jg .n8
    mov eax, edi
    add eax, edi
    dec eax
    invoke printf, char_num, eax
    inc edi
    jmp .c8
.n8:
    invoke printf, newline
    inc esi
    jmp .r8

; ==============================================================================
; SYSTEM PAUSE & EXIT
; ==============================================================================
pause_and_loop:
    invoke printf, newline
    invoke printf, pause_msg
    invoke _getch
    invoke printf, newline
    jmp main_menu

; ------------------------------------------------------------------------------
; EXIT: Show developer credits screen, wait for keypress, then quit
; ------------------------------------------------------------------------------
exit_program:
    invoke system, cls_cmd
    invoke printf, credits_msg
    invoke _getch
    invoke system, cls_cmd
    invoke exit, 0

; ==============================================================================
; DATA SEGMENT
; ==============================================================================
section '.data' data readable writeable

    cls_cmd     db 'cls', 0
    color_cmd   db 'color 0A', 0

    header      db 10, '================================================'
                db 10, '          PATTERN & SEQUENCE GENERATOR          '
                db 10, '================================================', 10, 0

    menu_str    db 10, ' --- GEOMETRIC PATTERNS ---'
                db 10, ' [1] Standard Triangle'
                db 10, ' [2] Inverted Triangle'
                db 10, ' [3] Hollow Square'
                db 10, ' [4] Solid Square'
                db 10, ' '
                db 10, ' --- MATHEMATICAL SEQUENCES ---'
                db 10, ' [5] Standard Number Cascade (1, 12, 123)'
                db 10, ' [6] Alphabet Cascade (A, AB, ABC)'
                db 10, ' [7] Even Number Cascade (2, 24, 246)'
                db 10, ' [8] Odd Number Cascade (1, 13, 135)'
                db 10, ' '
                db 10, ' [9] Exit Program'
                db 10, '------------------------------------------------'
                db 10, ' Select an Operation: ', 0

    prompt_size db 10, ' Enter Size (1-9): ', 0
    pause_msg   db 10, ' Task Complete. Press any key to continue...', 0
    err_msg     db 10, 10, ' INVALID INPUT. Try again.', 0

    char_star   db '* ', 0
    char_space  db '  ', 0
    char_num    db '%d ', 0
    char_alpha  db '%c', 0
    char_alpha_sp db '%c ', 0
    newline     db 10, 0

    ; ------------------------------------------------------------------
    ; CREDITS SCREEN  (shown when user presses 9)
    ; ------------------------------------------------------------------
    credits_msg db 10
                db 10, '  +----------------------------------------------+'
                db 10, '  ¦             THANK YOU FOR USING              ¦'
                db 10, '  ¦         PATTERN & SEQUENCE GENERATOR         ¦'
                db 10, '  ¦----------------------------------------------¦'
                db 10, '  ¦                                              ¦'
                db 10, '  ¦                DEVELOPED BY:                 ¦'
                db 10, '  ¦                                              ¦'
                db 10, '  ¦   >> Musaib Khan         (24-CyS-036)        ¦'
                db 10, '  ¦   >> Ali Abbas Qazi      (24-CyS-050)        ¦'
                db 10, '  ¦   >> Muhammad Ameer Khan (24-CyS-062)        ¦'
                db 10, '  ¦                                              ¦'
                db 10, '  ¦----------------------------------------------¦'
                db 10, '  ¦        Written in x86 Assembly (FASM)        ¦'
                db 10, '  +----------------------------------------------+'
                db 10
                db 10, '  Press any key to close...', 10, 0

    choice      db 0
    size        db 0

section '.idata' import data readable

    library msvcrt, 'msvcrt.dll'

    import msvcrt,\
           printf,  'printf',\
           _getch,  '_getch',\
           system,  'system',\
           exit,    'exit'