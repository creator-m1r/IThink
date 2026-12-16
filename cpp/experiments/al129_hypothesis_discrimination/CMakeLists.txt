add_executable(al129_hypothesis_discrimination main.cpp)
target_compile_options(al129_hypothesis_discrimination PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Wconversion;-Wsign-conversion>
)

add_test(NAME al129_hypothesis_discrimination COMMAND al129_hypothesis_discrimination)
