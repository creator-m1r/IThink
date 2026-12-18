add_executable(al176_online_changepoint main.cpp)
target_compile_options(al176_online_changepoint PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Wconversion;-Wsign-conversion>
)

add_test(NAME al176_online_changepoint COMMAND al176_online_changepoint)
