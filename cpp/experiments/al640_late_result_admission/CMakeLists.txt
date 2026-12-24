add_executable(al640_late_result_admission main.cpp)
target_compile_options(al640_late_result_admission PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Wconversion;-Wsign-conversion>
)
add_test(NAME al640_late_result_admission COMMAND al640_late_result_admission)
