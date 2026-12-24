add_executable(al320_late_result_admission main.cpp)
target_compile_options(al320_late_result_admission PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Wconversion;-Wsign-conversion>
)
add_test(NAME al320_late_result_admission COMMAND al320_late_result_admission)
