Login Info:
admin hamzasultan610@gmail.com 
technician ling@gmail.com
client johnsmith@gmail.com
password is 1234 for all 






Hello Professor I hope you are doing good and currently reading this i orginally said i would add email and python functionality like this 
# Simple Linear Regression using least squares

x = [1, 2, 3, 4, 5]
y = [2, 4, 5, 4, 6]

n = len(x)

mean_x = sum(x) / n
mean_y = sum(y) / n

numerator = 0
denominator = 0

for i in range(n):
    numerator += (x[i] - mean_x) * (y[i] - mean_y)
    denominator += (x[i] - mean_x) ** 2

m = numerator / denominator
b = mean_y - m * mean_x

print("Slope (m):", m)
print("Intercept (b):", b)

def predict(x_value):
    return m * x_value + b

print("Prediction for x = 6:", predict(6))

this is not for this and would be different but i didnt since i needed a lot of data and also for email holy there was too much to learn and put inside the project and due to time contraints and some problems was unable to i also made a lot of mistakes and propably going to fail which is good also the api was the simplest i could do just hets the data for appointments 

